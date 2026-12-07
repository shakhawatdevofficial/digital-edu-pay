@extends('school.layouts.app')

@section('title', 'Payments')
@section('breadcrumb', 'Payments')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Fee Payments</h1>
        <p class="text-sm text-[#707070] mt-0.5">View all completed online and cash fee payments with printable invoices.</p>
      </div>
      <a href="{{ route('school.fee-payments.export', request()->query()) }}" class="px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="download" class="w-4 h-4"></i>
        Export Excel
      </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('school.fee-payments.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-medium text-[#707070] mb-1">Search</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Invoice #, Txn ID, or Student..." class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="w-40">
        <label class="block text-xs font-medium text-[#707070] mb-1">Class</label>
        <select name="class_id" class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="">All Classes</option>
          @foreach ($classes as $cls)
            <option value="{{ $cls->id }}" {{ (string) request('class_id') === (string) $cls->id ? 'selected' : '' }}>{{ $cls->name }} {{ $cls->section ? '(' . $cls->section . ')' : '' }}</option>
          @endforeach
        </select>
      </div>
      <div class="w-36">
        <label class="block text-xs font-medium text-[#707070] mb-1">Method</label>
        <select name="payment_method" class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="">All Methods</option>
          <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
          <option value="dgepay" {{ request('payment_method') === 'dgepay' ? 'selected' : '' }}>Online (DGePay)</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-[#707070] mb-1">From Date</label>
        <input type="date" name="from" value="{{ request('from') }}" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[#707070] mb-1">To Date</label>
        <input type="date" name="to" value="{{ request('to') }}" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="flex items-center gap-2">
        <button type="submit" class="px-4 py-1.5 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition">Filter</button>
        @if (request()->hasAny(['search', 'class_id', 'payment_method', 'from', 'to']))
          <a href="{{ route('school.fee-payments.index') }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#707070]">Reset</a>
        @endif
      </div>
    </form>

    <!-- Payments Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Invoice</th>
              <th class="px-4 py-3 font-medium">Student</th>
              <th class="px-4 py-3 font-medium">Class &amp; Month</th>
              <th class="px-4 py-3 font-medium">Method / Txn ID</th>
              <th class="px-4 py-3 font-medium">Net Paid</th>
              <th class="px-4 py-3 font-medium">Paid At</th>
              <th class="px-4 py-3 font-medium text-right">Invoice</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($payments as $pay)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3 font-mono-code font-medium text-[#171717]">{{ $pay->invoice_number }}</td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $pay->student?->name ?? 'N/A' }}</p>
                  <p class="text-[11px] text-[#707070]">Roll: {{ $pay->student?->roll_number ?? '-' }}</p>
                </td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $pay->schoolClass?->name ?? '-' }} {{ $pay->schoolClass?->section ? '(' . $pay->schoolClass->section . ')' : '' }}</p>
                  <p class="text-[11px] text-[#707070]">{{ $pay->month }} {{ $pay->year }}</p>
                </td>
                <td class="px-4 py-3">
                  <p class="uppercase font-medium text-[#171717]">{{ $pay->payment_method ?? 'Online' }}</p>
                  <p class="font-mono-code text-[11px] text-[#707070]">{{ $pay->transaction_id ?? '-' }}</p>
                </td>
                <td class="px-4 py-3 font-semibold text-emerald-700">&#2547;{{ number_format($pay->total_amount, 2) }}</td>
                <td class="px-4 py-3 text-[#707070]">{{ $pay->paid_at ? \Carbon\Carbon::parse($pay->paid_at)->format('d M Y, h:i A') : '-' }}</td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('school.fee-payments.invoice', $pay) }}" target="_blank" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-emerald-50 hover:border-emerald-300 text-[#171717] transition inline-flex items-center gap-1.5">
                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-emerald-600"></i>
                    Invoice
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-4 py-8 text-center text-[#707070]">No paid fee records found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $payments->links() }}</div>
  </div>
@endsection
