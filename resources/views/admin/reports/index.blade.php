@extends('admin.layouts.app')

@section('title', 'Financial & Reports')
@section('breadcrumb', 'Financial & Reports')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Financial &amp; Reports</h1>
        <p class="text-sm text-[#707070] mt-0.5">Detailed revenue, VAT, discount, and payment transaction statements.</p>
      </div>
      <div class="flex items-center gap-2 self-start sm:self-auto">
        <a href="{{ route('admin.reports.export', ['from' => request('from'), 'to' => request('to')]) }}" class="px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="download" class="w-4 h-4"></i>
          Export Excel
        </a>
        <button type="button" onclick="window.print()" class="px-4 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="printer" class="w-4 h-4 text-[#24b47e]"></i>
          Print Report
        </button>
      </div>
    </div>

    <!-- Date Filter -->
    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-end gap-4">
      <div>
        <label class="block text-xs font-medium text-[#707070] mb-1">From Date</label>
        <input type="date" name="from" value="{{ request('from') }}" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#707070] mb-1">To Date</label>
        <input type="date" name="to" value="{{ request('to') }}" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="flex items-center gap-2">
        <button type="submit" class="px-4 py-1.5 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Filter</button>
        @if (request()->hasAny(['from', 'to']))
          <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#707070]">Reset</a>
        @endif
      </div>
    </form>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070]">Gross Subtotal</p>
        <p class="text-2xl font-semibold text-[#171717] mt-1">&#2547;{{ number_format($totalSubtotal, 2) }}</p>
      </div>
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070]">Total VAT Collected</p>
        <p class="text-2xl font-semibold text-[#171717] mt-1">&#2547;{{ number_format($totalVat, 2) }}</p>
      </div>
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070]">Total Discounts</p>
        <p class="text-2xl font-semibold text-rose-600 mt-1">-&#2547;{{ number_format($totalDiscount, 2) }}</p>
      </div>
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070]">Net Revenue</p>
        <p class="text-2xl font-semibold text-[#24b47e] mt-1">&#2547;{{ number_format($totalAmount, 2) }}</p>
      </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-5 py-4 border-b border-[#ededed]">
        <h2 class="text-sm font-medium text-[#171717]">Payment Transactions</h2>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Invoice</th>
              <th class="px-4 py-3 font-medium">Institution / User</th>
              <th class="px-4 py-3 font-medium">Plan</th>
              <th class="px-4 py-3 font-medium">Method</th>
              <th class="px-4 py-3 font-medium">Subtotal</th>
              <th class="px-4 py-3 font-medium">VAT</th>
              <th class="px-4 py-3 font-medium">Total</th>
              <th class="px-4 py-3 font-medium">Paid At</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($payments as $pay)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3 font-mono-code font-medium text-[#171717]">{{ $pay->invoice_number }}</td>
                <td class="px-4 py-3 text-[#171717]">{{ $pay->user?->name ?? 'N/A' }}</td>
                <td class="px-4 py-3 text-[#707070]">{{ $pay->plan?->name ?? 'N/A' }}</td>
                <td class="px-4 py-3 uppercase text-[#707070]">{{ $pay->payment_method ?? 'N/A' }}</td>
                <td class="px-4 py-3 text-[#171717]">&#2547;{{ number_format($pay->subtotal, 2) }}</td>
                <td class="px-4 py-3 text-[#707070]">&#2547;{{ number_format($pay->vat_amount, 2) }}</td>
                <td class="px-4 py-3 font-semibold text-[#24b47e]">&#2547;{{ number_format($pay->total_amount, 2) }}</td>
                <td class="px-4 py-3 text-[#707070]">{{ $pay->paid_at ? $pay->paid_at->format('d M Y') : '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="px-4 py-8 text-center text-[#707070]">No paid transactions found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $payments->links() }}</div>
  </div>
@endsection
