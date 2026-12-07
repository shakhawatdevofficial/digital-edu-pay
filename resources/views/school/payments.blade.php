@extends('school.layouts.app')

@section('title', 'Payments — Institute Panel')
@section('page_title', 'Payments')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Payment History</h1>
        <p class="text-xs text-[#707070] mt-1">View all your transactions and download invoices.</p>
    </div>

    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Transaction ID</th>
                        <th class="py-3 px-4">Plan</th>
                        <th class="py-3 px-4">Discount</th>
                        <th class="py-3 px-4">Total Paid</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-[#fafafa]">
                            <td class="py-3 px-4 font-mono font-medium text-[#171717]">{{ $payment->invoice_number }}</td>
                            <td class="py-3 px-4 font-mono text-[#707070]">{{ $payment->transaction_id }}</td>
                            <td class="py-3 px-4 text-[#171717]">{{ $payment->plan?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-emerald-600">
                                @if($payment->discount_amount > 0)
                                    -&#2547;{{ number_format($payment->discount_amount, 0) }}
                                @else
                                    &mdash;
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($payment->total_amount, 0) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $payment->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($payment->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('school.payments.invoice', $payment) }}"
                                   class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition">
                                    View Invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-[#707070]">
                                No payments recorded yet.
                            </td>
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
