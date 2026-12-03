<?php

namespace App\Http\Controllers;

use App\Models\DgePaySetting;
use App\Models\GeneralSetting;
use App\Models\Institution;
use App\Models\ParentNotification;
use App\Models\SchoolClass;
use App\Models\SchoolNotification;
use App\Models\Student;
use App\Models\StudentFee;
use App\Services\DgePayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PublicPaymentController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $institution = Institution::where('slug', $slug)->where('status', true)->firstOrFail();
        $classes = SchoolClass::where('user_id', $institution->user_id)->where('status', true)->orderBy('name')->get();
        $generalSetting = GeneralSetting::first();

        $classId = $request->query('class_id');
        $rollNumber = trim((string) $request->query('roll_number', ''));

        $student = null;
        $unpaidFees = collect();
        $searched = false;

        if ($classId && $rollNumber !== '') {
            $searched = true;
            $student = Student::with(['schoolClass', 'studentGroup'])
                ->where('user_id', $institution->user_id)
                ->where('school_class_id', $classId)
                ->where('roll_number', $rollNumber)
                ->first();

            if ($student) {
                $unpaidFees = StudentFee::where('user_id', $institution->user_id)
                    ->where('student_id', $student->id)
                    ->where('status', 'unpaid')
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get();
            }
        }

        return view('public.pay', compact(
            'institution',
            'classes',
            'generalSetting',
            'classId',
            'rollNumber',
            'student',
            'unpaidFees',
            'searched'
        ));
    }

    public function initiate(Request $request, string $slug, DgePayService $dgePayService)
    {
        $institution = Institution::where('slug', $slug)->where('status', true)->firstOrFail();

        $schoolDgp = DgePaySetting::where('user_id', $institution->user_id)->first();
        if (! $schoolDgp || empty($schoolDgp->client_id) || empty($schoolDgp->client_secret_key) || empty($schoolDgp->client_api_key)) {
            return back()->with('error', 'Payment gateway is not configured for this institute yet.');
        }

        $validated = $request->validate([
            'fee_ids' => 'required|array|min:1',
            'fee_ids.*' => 'integer|exists:student_fees,id',
        ]);

        $fees = StudentFee::with('student')
            ->where('user_id', $institution->user_id)
            ->whereIn('id', $validated['fee_ids'])
            ->where('status', 'unpaid')
            ->get();

        if ($fees->isEmpty()) {
            return back()->with('error', 'No valid unpaid fees selected.');
        }

        $totalAmount = round((float) $fees->sum('total_amount'), 2);
        $batchTxnId = 'PUBTXN-'.strtoupper(Str::random(10));

        Cache::put("public_pay_{$batchTxnId}", $fees->pluck('id')->all(), now()->addHours(2));

        $studentName = $fees->first()->student?->name ?? 'Student';
        $response = $dgePayService->useCredentials($schoolDgp)->initiatePayment([
            'amount' => $totalAmount,
            'orderId' => $batchTxnId,
            'redirectUrl' => route('public.pay.callback', ['slug' => $slug, 'txn_id' => $batchTxnId]),
            'description' => $institution->name.' - Fee Payment ('.$studentName.')',
            'unique_user_reference' => $institution->email ?: 'public_'.$institution->id,
            'meta_data' => [
                'custom_field_1' => substr($studentName, 0, 50),
                'custom_field_2' => substr($institution->name, 0, 50),
                'custom_field_3' => 'batch_'.$batchTxnId,
            ],
        ]);

        if (! ($response['success'] ?? false) || empty($response['payment_url'])) {
            return back()->with('error', $response['message'] ?? 'Unable to initiate payment.');
        }

        return redirect()->away($response['payment_url']);
    }

    public function callback(Request $request, string $slug, DgePayService $dgePayService)
    {
        $institution = Institution::where('slug', $slug)->where('status', true)->firstOrFail();
        $txnId = $request->query('txn_id') ?? $request->input('unique_txn_id');

        if (! $txnId) {
            return redirect()->route('public.pay.show', $slug)->with('error', 'Missing transaction reference.');
        }

        $feeIds = Cache::get("public_pay_{$txnId}", []);
        if (empty($feeIds)) {
            return redirect()->route('public.pay.show', $slug)->with('error', 'Payment session expired or invalid.');
        }

        $schoolDgp = DgePaySetting::where('user_id', $institution->user_id)->first();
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
            $methodLabel = $channel ? 'DGePay ('.$channel.')' : 'DGePay';

            $fees = StudentFee::with(['student.parents', 'schoolClass'])
                ->where('user_id', $institution->user_id)
                ->whereIn('id', $feeIds)
                ->get();

            foreach ($fees as $fee) {
                if ($fee->status !== 'paid') {
                    $fee->update([
                        'status' => 'paid',
                        'payment_method' => $methodLabel,
                        'transaction_id' => $txnId.'-'.$fee->id,
                        'paid_at' => now(),
                    ]);

                    $monthName = date('F', mktime(0, 0, 0, $fee->month, 1));
                    foreach ($fee->student?->parents ?? [] as $parent) {
                        ParentNotification::create([
                            'user_id' => $parent->id,
                            'title' => 'Fee Payment Received',
                            'message' => "{$monthName} {$fee->year} fee of ৳".number_format($fee->total_amount, 0)." for {$fee->student->name} was paid via {$methodLabel}.",
                            'url' => route('parent.fees.receipt', $fee),
                            'is_read' => false,
                        ]);
                    }
                }
            }

            $totalPaid = $fees->sum('total_amount');
            $studentName = $fees->first()?->student?->name ?? 'A student';

            SchoolNotification::create([
                'user_id' => $institution->user_id,
                'title' => 'Public Fee Payment Received',
                'message' => "{$studentName} paid ৳".number_format($totalPaid, 0)." (".count($fees)." month(s)) via {$methodLabel}.",
                'url' => route('school.fees.index'),
                'is_read' => false,
            ]);

            $generalSetting = GeneralSetting::first();

            return view('public.pay-receipt', compact('institution', 'fees', 'txnId', 'methodLabel', 'totalPaid', 'generalSetting'));
        }

        return redirect()->route('public.pay.show', $slug)->with('error', 'Payment was not completed.');
    }
}
