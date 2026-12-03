@extends('parent.layouts.app')

@section('title', 'Payment History — Parent Panel')
@section('page_title', 'Payment History')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Payment History</h1>
        <p class="text-xs text-[#707070] mt-1">All completed fee payments with date, student, method, and invoice details.</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Month</th>
                        <th class="py-3 px-4">Method</th>
                        <th class="py-3 px-4">Amount Paid</th>
                        <th class="py-3 px-4">Paid At</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-[#fafafa]">
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ $payment->invoice_number }}</td>
                            <td class="py-3 px-4">
                                <p class="font-medium text-[#171717]">{{ $payment->student?->name ?? 'N/A' }}</p>
                                <p class="text-[11px] text-[#707070]">{{ $payment->schoolClass?->name ?? '' }}</p>
                            </td>
                            <td class="py-3 px-4 text-[#707070]">{{ date('F Y', mktime(0, 0, 0, $payment->month, 1, $payment->year)) }}</td>
                            <td class="py-3 px-4 text-[#171717]">{{ $payment->payment_method ?? 'DGePay' }}</td>
                            <td class="py-3 px-4 font-semibold text-emerald-600">&#2547;{{ number_format($payment->total_amount, 2) }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ ($payment->paid_at ?? $payment->updated_at)->format('d M Y, h:i A') }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('parent.fees.receipt', $payment) }}"
                                   class="inline-flex items-center px-3 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa]">
                                    View Invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-[#707070]">No payment history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
