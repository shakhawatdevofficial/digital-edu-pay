<?php

namespace App\Http\Controllers;

use App\Models\DgePaySetting;
use App\Models\ParentNotification;
use App\Models\StudentFee;
use App\Services\DgePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ParentController extends Controller
{
    /**
     * Show the parent dashboard.
     */
    public function dashboard()
    {
        $studentIds = auth()->user()->students()->pluck('students.id');

        $childrenCount = $studentIds->count();
        $totalPaid = StudentFee::whereIn('student_id', $studentIds)->where('status', 'paid')->sum('total_amount');
        $totalDue = StudentFee::whereIn('student_id', $studentIds)->where('status', 'unpaid')->sum('total_amount');
        $unreadNotifications = ParentNotification::where('user_id', auth()->id())->where('is_read', false)->count();

        $dueFees = StudentFee::with(['student', 'schoolClass'])
            ->whereIn('student_id', $studentIds)
            ->where('status', 'unpaid')
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = StudentFee::with(['student', 'schoolClass'])
            ->whereIn('student_id', $studentIds)
            ->where('status', 'paid')
            ->latest('paid_at')
            ->take(5)
            ->get();

        return view('parent.dashboard', compact(
            'childrenCount',
            'totalPaid',
            'totalDue',
            'unreadNotifications',
            'dueFees',
            'recentPayments'
        ));
    }

    /**
     * Show all students (children) linked to the authenticated parent.
     */
    public function myChildren()
    {
        $children = auth()->user()->students()
            ->with(['schoolClass', 'studentGroup', 'school.institution'])
            ->latest()
            ->get();

        return view('parent.children.index', compact('children'));
    }

    /**
     * Show all fees for the parent's linked students.
     */
    public function fees()
    {
        $studentIds = auth()->user()->students()->pluck('students.id');

        $fees = StudentFee::with(['student', 'schoolClass', 'school'])
            ->whereIn('student_id', $studentIds)
            ->latest()
            ->paginate(20);

        return view('parent.fees.index', compact('fees'));
    }

    /**
     * Initiate DGePay payment for a student fee.
     */
    public function payFee(StudentFee $studentFee, DgePayService $dgePayService)
    {
        $isLinked = auth()->user()->students()->where('students.id', $studentFee->student_id)->exists();
        abort_if(! $isLinked, 403);

        if ($studentFee->status === 'paid') {
            return redirect()->route('parent.fees.receipt', $studentFee)->with('success', 'This fee is already paid.');
        }

        $schoolDgp = DgePaySetting::where('user_id', $studentFee->user_id)->first();
        if (! $schoolDgp || empty($schoolDgp->client_id) || empty($schoolDgp->client_secret_key) || empty($schoolDgp->client_api_key)) {
            return back()->with('error', 'Payment gateway is not configured for this school yet.');
        }

        $txnId = 'FEETXN-'.strtoupper(Str::random(10));
        $studentFee->update(['transaction_id' => $txnId]);

        $response = $dgePayService->useCredentials($schoolDgp)->initiatePayment([
            'amount' => (float) $studentFee->total_amount,
            'orderId' => $txnId,
            'redirectUrl' => route('parent.fees.callback', ['txn_id' => $txnId]),
            'description' => 'School Fee: '.$studentFee->student?->name.' ('.$studentFee->month.'/'.$studentFee->year.')',
            'unique_user_reference' => auth()->user()->email,
            'meta_data' => [
                'custom_field_1' => substr(auth()->user()->name, 0, 50),
                'custom_field_2' => substr(auth()->user()->email, 0, 50),
                'custom_field_3' => 'fee_'.$studentFee->id,
            ],
        ]);

        if (! ($response['success'] ?? false) || empty($response['payment_url'])) {
            return back()->with('error', $response['message'] ?? 'Unable to initiate payment.');
        }

        return redirect()->away($response['payment_url']);
    }

    /**
     * Handle DGePay callback for student fee payment.
     */
    public function feeCallback(Request $request, DgePayService $dgePayService)
    {
        $txnId = $request->query('txn_id') ?? $request->input('unique_txn_id');
        if (! $txnId) {
            return redirect()->route('parent.fees.index')->with('error', 'Missing transaction reference.');
        }

        $studentFee = StudentFee::where('transaction_id', $txnId)->firstOrFail();

        if ($studentFee->status === 'paid') {
            return redirect()->route('parent.fees.receipt', $studentFee)->with('success', 'Payment already verified.');
        }

        $schoolDgp = DgePaySetting::where('user_id', $studentFee->user_id)->first();
        if ($schoolDgp) {
            $dgePayService->useCredentials($schoolDgp);
        }

        $statusResult = $dgePayService->getTransactionStatus($txnId);
        $gatewayStatus = (string) ($statusResult['data']['status_code']
            ?? $statusResult['data']['status']
            ?? $request->input('status_code')
            ?? $request->input('status')
            ?? '');

        if (($statusResult['success'] ?? false) && $gatewayStatus === DgePayService::STATUS_SUCCESS) {
            $channel = $statusResult['data']['payment_method']
                ?? $statusResult['data']['channel']
                ?? $statusResult['data']['payment_channel']
                ?? $request->input('payment_method')
                ?? null;

            $studentFee->update([
                'status' => 'paid',
                'payment_method' => $channel ? 'DGePay ('.$channel.')' : 'DGePay',
                'paid_by_parent_id' => auth()->id(),
                'paid_at' => now(),
            ]);

            \App\Models\SchoolNotification::create([
                'user_id' => $studentFee->user_id,
                'title' => 'Fee Payment Received',
                'message' => ($studentFee->student?->name ?? 'A student').' paid ৳'.number_format($studentFee->total_amount, 0).' via '.($channel ?: 'DGePay').'.',
                'url' => route('school.fees.index'),
                'is_read' => false,
            ]);

            return redirect()->route('parent.fees.receipt', $studentFee)->with('success', 'Fee paid successfully!');
        }

        return redirect()->route('parent.fees.index')->with('error', 'Payment was not completed.');
    }

    /**
     * Show standalone receipt for a student fee.
     */
    public function feeReceipt(StudentFee $studentFee)
    {
        $isLinked = auth()->user()->students()->where('students.id', $studentFee->student_id)->exists();
        abort_if(! $isLinked, 403);

        $studentFee->load(['student.studentGroup', 'schoolClass', 'school.institution', 'paidByParent']);
        $generalSetting = \App\Models\GeneralSetting::first();

        return view('parent.fees.receipt', compact('studentFee', 'generalSetting'));
    }

    /**
     * Show payment history for the authenticated parent.
     */
    public function paymentHistory()
    {
        $studentIds = auth()->user()->students()->pluck('students.id');

        $payments = StudentFee::with(['student', 'schoolClass', 'school.institution'])
            ->where('status', 'paid')
            ->where(function ($q) use ($studentIds) {
                $q->where('paid_by_parent_id', auth()->id())
                    ->orWhereIn('student_id', $studentIds);
            })
            ->latest('paid_at')
            ->paginate(20);

        return view('parent.payments.history', compact('payments'));
    }

    /**
     * Show all notifications for the authenticated parent.
     */
    public function notifications()
    {
        $notifications = ParentNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('parent.notifications.index', compact('notifications'));
    }

    /**
     * Mark a notification as read and redirect to its URL.
     */
    public function readNotification(ParentNotification $notification)
    {
        abort_if((int) $notification->user_id !== (int) auth()->id(), 403);
        $notification->update(['is_read' => true]);

        return redirect($notification->url ?: route('parent.notifications.index'));
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead()
    {
        ParentNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete all notifications.
     */
    public function deleteAllNotifications()
    {
        ParentNotification::where('user_id', auth()->id())->delete();

        return back()->with('success', 'All notifications deleted.');
    }

    /**
     * Delete a specific notification.
     */
    public function destroyNotification(ParentNotification $notification)
    {
        abort_if((int) $notification->user_id !== (int) auth()->id(), 403);
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Show the parent profile page.
     */
    public function profile()
    {
        return view('parent.profile', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update the parent's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^01[3-9][0-9]{8}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (e.g. 017XXXXXXXX).',
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo && file_exists(public_path($user->photo))) {
                @unlink(public_path($user->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/profiles', $filename, 'public');
            $validated['photo'] = 'storage/uploads/profiles/' . $filename;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the change password page.
     */
    public function password()
    {
        return view('parent.change-password');
    }

    /**
     * Update the parent's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
