@extends('school.layouts.app')

@section('title', 'Reports — Institute Panel')
@section('page_title', 'Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Fee &amp; Collection Reports</h1>
            <p class="text-xs text-[#707070] mt-1">Detailed monthly, yearly, and class-wise fee collection reports.</p>
        </div>
        <a href="{{ route('school.reports.export', request()->query()) }}"
           class="print:hidden px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition inline-flex items-center gap-1.5 self-start">
            <i data-lucide="download" class="w-4 h-4"></i>
            Export Excel
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('school.reports.index') }}" class="print:hidden bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-center gap-2.5 text-xs">
        <select name="month" onchange="this.form.submit()" class="px-3 py-2 border border-[#dfdfdf] rounded-md bg-white">
            <option value="">All Months</option>
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ ($month ?? '') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
            @endfor
        </select>
        <input type="number" name="year" value="{{ $year ?? now()->year }}" min="2020" max="2100"
               class="w-24 px-3 py-2 border border-[#dfdfdf] rounded-md bg-white">
        <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 border border-[#dfdfdf] rounded-md bg-white">
            <option value="">All Classes</option>
            @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-[#dfdfdf] rounded-md bg-white">
            <option value="">All Status</option>
            <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="unpaid" {{ ($status ?? '') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
            Filter
        </button>
    </form>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Invoices</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">{{ $totalInvoices }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Collected</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">&#2547;{{ number_format($totalCollected, 0) }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Due</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">&#2547;{{ number_format($totalDue, 0) }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Discount</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">&#2547;{{ number_format($totalDiscount, 0) }}</p>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Class</th>
                        <th class="py-3 px-4">Month</th>
                        <th class="py-3 px-4">Method</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($fees as $fee)
                        <tr class="hover:bg-[#fafafa]">
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ $fee->invoice_number }}</td>
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $fee->student?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $fee->schoolClass?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ date('M Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $fee->payment_method ?? '—' }}</td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($fee->total_amount, 0) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $fee->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($fee->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-[#707070]">No records found for the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fees->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed] print:hidden">
                {{ $fees->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
