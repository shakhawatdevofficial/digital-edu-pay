@extends('parent.layouts.app')

@section('title', 'Student Fees — Parent Panel')
@section('page_title', 'Student Fees')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Student Fees</h1>
        <p class="text-xs text-[#707070] mt-1">View due and paid monthly fees for your children.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Class</th>
                        <th class="py-3 px-4">Month</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($fees as $fee)
                        <tr class="hover:bg-[#fafafa]">
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ $fee->invoice_number }}</td>
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $fee->student?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $fee->schoolClass?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ date('F', mktime(0, 0, 0, $fee->month, 1)) }} {{ $fee->year }}</td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($fee->total_amount, 0) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $fee->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($fee->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @if($fee->status === 'paid')
                                    <a href="{{ route('parent.fees.receipt', $fee) }}"
                                       class="inline-flex items-center px-3 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa]">
                                        View Receipt
                                    </a>
                                @else
                                    <form action="{{ route('parent.fees.pay', $fee) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1 text-[11px] font-medium rounded bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer">
                                            Pay Now
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-[#707070]">No student fees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fees->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $fees->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
