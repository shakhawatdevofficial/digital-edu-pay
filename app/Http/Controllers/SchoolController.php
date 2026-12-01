<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\GeneralSetting;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\DgePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SchoolController extends Controller
{
    /**
     * Show the school dashboard.
     */
    public function dashboard()
    {
        return view('school.dashboard');
    }

    /**
     * Show all available pricing plans (excluding custom plans).
     */
    public function pricingPlans()
    {
        $hasActiveSubscription = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists();

        if ($hasActiveSubscription) {
            return redirect()->route('school.subscriptions');
        }

        $plans = Plan::where('is_custom', false)->orderBy('sort_order')->orderBy('id')->get();

        return view('school.pricing-plans', compact('plans'));
    }

    /**
     * Show the checkout page for the selected plan and student range.
     */
    public function checkout(Request $request)
    {
        $plan = Plan::where('is_custom', false)->findOrFail($request->query('plan_id'));
        $ranges = collect($plan->ranges ?? []);
        $selectedRange = $ranges->firstWhere('label', $request->query('range')) ?? $ranges->first() ?? ['label' => 'N/A', 'price' => 0];
        $billingCycle = $request->query('billing_cycle') === 'yearly' ? 'yearly' : 'monthly';

        $monthlyPrice = $billingCycle === 'yearly'
            ? (int) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
            : (int) ($selectedRange['price'] ?? 0);
        $setupCharge = (int) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);
        $subtotal = $monthlyPrice + $setupCharge;
        $vatPercentage = (float) (GeneralSetting::first()?->vat_percentage ?? 5);
        $vatAmount = (int) round($subtotal * ($vatPercentage / 100));
        $totalPayable = $subtotal + $vatAmount;

        return view('school.checkout', compact(
            'plan',
            'selectedRange',
            'billingCycle',
            'monthlyPrice',
            'setupCharge',
            'vatPercentage',
            'vatAmount',
            'totalPayable'
        ));
    }

    /**
     * Validate and apply a coupon code on checkout.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'plan_id' => 'required|integer|exists:plans,id',
            'total_payable' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($request->code))])->first();

        if (!$coupon || !$coupon->status) {
            return response()->json(['message' => 'Invalid or inactive coupon code.'], 422);
        }

        $today = now()->startOfDay();
        if ($coupon->start_date && $today->lt($coupon->start_date->startOfDay())) {
            return response()->json(['message' => 'This coupon is not active yet.'], 422);
        }
        if ($coupon->end_date && $today->gt($coupon->end_date->endOfDay())) {
            return response()->json(['message' => 'This coupon has expired.'], 422);
        }

        if ($coupon->plan_id && (int) $coupon->plan_id !== (int) $request->plan_id) {
            return response()->json(['message' => 'This coupon is not valid for the selected plan.'], 422);
        }

        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            return response()->json(['message' => 'This coupon has reached its maximum usage limit.'], 422);
        }

        if ($coupon->per_user_limit !== null) {
            $userUsedCount = Payment::where('user_id', auth()->id())
                ->where('coupon_id', $coupon->id)
                ->where('status', 'paid')
                ->count();

            if ($userUsedCount >= $coupon->per_user_limit) {
                return response()->json(['message' => 'You have already reached the usage limit for this coupon.'], 422);
            }
        }

        $totalPayable = (float) $request->total_payable;
        if ($coupon->discount_type === 'percentage') {
            $discount = round(($totalPayable * $coupon->discount_value) / 100, 2);
        } else {
            $discount = min((float) $coupon->discount_value, $totalPayable);
        }

        $newTotal = max(0, round($totalPayable - $discount, 2));

        return response()->json([
            'message' => 'Coupon applied successfully!',
            'code' => $coupon->code,
            'discount' => $discount,
            'total_payable' => $newTotal,
        ]);
    }

    /**
     * Initiate DGePay payment for the selected plan (all amounts calculated on backend).
     */
    public function initiatePayment(Request $request, DgePayService $dgePayService)
    {
        $request->validate([
            'plan_id' => 'required|integer|exists:plans,id',
            'range' => 'nullable|string',
            'billing_cycle' => 'nullable|in:monthly,yearly',
            'coupon_code' => 'nullable|string',
        ]);

        $plan = Plan::where('is_custom', false)->findOrFail($request->plan_id);
        $ranges = collect($plan->ranges ?? []);
        $selectedRange = $ranges->firstWhere('label', $request->range) ?? $ranges->first() ?? ['label' => 'N/A', 'price' => 0];
        $billingCycle = $request->input('billing_cycle') === 'yearly' ? 'yearly' : 'monthly';

        $monthlyPrice = $billingCycle === 'yearly'
            ? (int) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
            : (int) ($selectedRange['price'] ?? 0);
        $setupCharge = (int) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);
        $subtotal = $monthlyPrice + $setupCharge;
        $vatPercentage = (float) (GeneralSetting::first()?->vat_percentage ?? 5);
        $vatAmount = (int) round($subtotal * ($vatPercentage / 100));
        $totalBeforeDiscount = $subtotal + $vatAmount;

        $discount = 0;
        $coupon = null;

        if ($request->filled('coupon_code')) {
            $candidate = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($request->coupon_code))])->first();
            $today = now()->startOfDay();

            $withinPerUserLimit = $candidate && ($candidate->per_user_limit === null || Payment::where('user_id', auth()->id())
                ->where('coupon_id', $candidate->id)
                ->where('status', 'paid')
                ->count() < $candidate->per_user_limit);

            if ($candidate && $candidate->status
                && (! $candidate->start_date || $today->gte($candidate->start_date->startOfDay()))
                && (! $candidate->end_date || $today->lte($candidate->end_date->endOfDay()))
                && (! $candidate->plan_id || (int) $candidate->plan_id === (int) $plan->id)
                && ($candidate->max_uses === null || $candidate->used_count < $candidate->max_uses)
                && $withinPerUserLimit
            ) {
                $coupon = $candidate;
                if ($coupon->discount_type === 'percentage') {
                    $discount = round(($totalBeforeDiscount * $coupon->discount_value) / 100, 2);
                } else {
                    $discount = min((float) $coupon->discount_value, $totalBeforeDiscount);
                }
            }
        }

        $totalPayable = max(0, round($totalBeforeDiscount - $discount, 2));
        $transactionId = 'TXN-'.strtoupper(Str::random(12));
        $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        $payment = Payment::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => auth()->id(),
            'plan_id' => $plan->id,
            'coupon_id' => $coupon?->id,
            'transaction_id' => $transactionId,
            'student_range' => $selectedRange['label'] ?? 'N/A',
            'billing_cycle' => $billingCycle,
            'subtotal' => $subtotal,
            'vat_amount' => $vatAmount,
            'discount_amount' => $discount,
            'total_amount' => $totalPayable,
            'payment_method' => 'DGePay',
            'status' => 'pending',
        ]);

        $response = $dgePayService->initiatePayment([
            'amount' => $totalPayable,
            'orderId' => $transactionId,
            'redirectUrl' => route('school.payment.callback', ['txn_id' => $transactionId]),
            'description' => 'Subscription: '.$plan->name.' ('.$payment->student_range.')',
            'unique_user_reference' => auth()->user()->email,
            'meta_data' => [
                'custom_field_1' => substr(auth()->user()->name, 0, 50),
                'custom_field_2' => substr(auth()->user()->email, 0, 50),
                'custom_field_3' => 'plan_'.$plan->id,
            ],
        ]);

        if (! ($response['success'] ?? false) || empty($response['payment_url'])) {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => $response,
            ]);

            return back()->with('error', $response['message'] ?? 'Unable to initiate payment with DGePay.');
        }

        return redirect()->away($response['payment_url']);
    }

    /**
     * Handle DGePay payment callback.
     */
    public function paymentCallback(Request $request, DgePayService $dgePayService)
    {
        $txnId = $request->query('txn_id') ?? $request->input('unique_txn_id');

        if (! $txnId) {
            return redirect()->route('school.pricing-plans')->with('error', 'Missing transaction reference.');
        }

        $payment = Payment::where('transaction_id', $txnId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($payment->status === 'paid') {
            return redirect()->route('school.subscriptions')->with('success', 'Your '.($payment->plan?->name ?? 'selected').' subscription activated!');
        }

        $statusResult = $dgePayService->getTransactionStatus($txnId);
        $gatewayStatus = (string) ($statusResult['data']['status_code']
            ?? $statusResult['data']['status']
            ?? $request->input('status_code')
            ?? $request->input('status')
            ?? '');

        if (($statusResult['success'] ?? false) && $gatewayStatus === DgePayService::STATUS_SUCCESS) {
            DB::transaction(function () use ($payment, $statusResult) {
                $plan = $payment->plan;
                $ranges = collect($plan->ranges ?? []);
                $selectedRange = $ranges->firstWhere('label', $payment->student_range) ?? $ranges->first() ?? ['price' => 0];
                $monthlyFee = $payment->billing_cycle === 'yearly'
                    ? (float) ($selectedRange['yearly_price'] ?? (($selectedRange['price'] ?? 0) * 12))
                    : (float) ($selectedRange['price'] ?? 0);
                $setupCharge = (float) preg_replace('/[^0-9]/', '', (string) $plan->setup_charge);

                Subscription::where('user_id', $payment->user_id)
                    ->where('status', 'active')
                    ->update(['status' => 'cancelled']);

                $subscription = Subscription::create([
                    'user_id' => $payment->user_id,
                    'plan_id' => $payment->plan_id,
                    'student_range' => $payment->student_range,
                    'billing_cycle' => $payment->billing_cycle ?? 'monthly',
                    'monthly_fee' => $monthlyFee,
                    'setup_charge' => $setupCharge,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => ($payment->billing_cycle ?? 'monthly') === 'yearly' ? now()->addYear() : now()->addMonth(),
                ]);

                $payment->update([
                    'subscription_id' => $subscription->id,
                    'status' => 'paid',
                    'gateway_response' => $statusResult['data'] ?? $statusResult,
                    'paid_at' => now(),
                ]);

                if ($payment->coupon_id) {
                    Coupon::where('id', $payment->coupon_id)->increment('used_count');
                }
            });

            return redirect()->route('school.subscriptions')->with('success', 'Your '.($payment->plan?->name ?? 'selected').' subscription activated!');
        }

        $payment->update([
            'status' => $gatewayStatus === DgePayService::STATUS_CANCELLED ? 'cancelled' : 'failed',
            'gateway_response' => $statusResult['data'] ?? $statusResult,
        ]);

        return redirect()->route('school.payments')->with('error', 'Payment was not completed.');
    }

    /**
     * Show school active subscription details.
     */
    public function subscriptions()
    {
        $subscription = Subscription::with('plan')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->latest()
            ->first()
            ?? Subscription::with('plan')->where('user_id', auth()->id())->latest()->first();

        return view('school.subscriptions', compact('subscription'));
    }

    /**
     * Show school payments history.
     */
    public function payments()
    {
        $payments = Payment::with(['plan', 'coupon'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('school.payments', compact('payments'));
    }

    /**
     * Show invoice details for a payment.
     */
    public function invoice(Payment $payment)
    {
        abort_if((int) $payment->user_id !== (int) auth()->id(), 403);

        return redirect()->route('invoice.public', $payment->invoice_number);
    }

    /**
     * Show public standalone invoice page (accessible via QR code).
     */
    public function publicInvoice(string $invoice_number)
    {
        $payment = Payment::with(['plan', 'coupon', 'subscription', 'user'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        $generalSetting = GeneralSetting::first();

        return view('school.invoice', compact('payment', 'generalSetting'));
    }

    /**
     * Show the school admin profile page.
     */
    public function profile()
    {
        return view('school.profile', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Update the school admin's profile.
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
            $file->move(public_path('uploads/profiles'), $filename);
            $validated['photo'] = 'uploads/profiles/' . $filename;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the change password page.
     */
    public function password()
    {
        return view('school.change-password');
    }

    /**
     * Update the school admin's password.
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
