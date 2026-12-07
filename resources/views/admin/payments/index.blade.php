@extends('admin.layouts.app')

@section('title', 'Subscription Payments')
@section('breadcrumb', 'Payments')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Subscription Payments</h1>
        <p class="text-sm text-[#707070] mt-0.5">View all payments made by institutions when subscribing to plans.</p>
      </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.payments.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-medium text-[#707070] mb-1">Search Invoice / Txn / School</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Invoice, Transaction ID, or School..." class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="w-44">
        <label class="block text-xs font-medium text-[#707070] mb-1">Status</label>
        <select name="status" onchange="this.form.submit()" class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="">All Status</option>
          <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
          <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
      </div>
      <div class="flex items-center gap-2">
        <button type="submit" class="px-4 py-1.5 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Filter</button>
        @if (request()->hasAny(['search', 'status']))
          <a href="{{ route('admin.payments.index') }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#707070]">Reset</a>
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
              <th class="px-4 py-3 font-medium">School / User</th>
              <th class="px-4 py-3 font-medium">Plan &amp; Cycle</th>
              <th class="px-4 py-3 font-medium">Method / Txn ID</th>
              <th class="px-4 py-3 font-medium">Total Amount</th>
              <th class="px-4 py-3 font-medium">Status</th>
              <th class="px-4 py-3 font-medium">Paid At</th>
              <th class="px-4 py-3 font-medium text-right">Invoice</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($payments as $pay)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3 font-mono-code font-medium text-[#171717]">{{ $pay->invoice_number }}</td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $pay->user?->name ?? 'N/A' }}</p>
                  <p class="text-[11px] text-[#707070]">{{ $pay->user?->email ?? '' }}</p>
                </td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $pay->plan?->name ?? 'N/A' }}</p>
                  <p class="text-[11px] text-[#707070] capitalize">{{ $pay->billing_cycle ?? 'monthly' }} &middot; {{ $pay->student_range ?? '-' }}</p>
                </td>
                <td class="px-4 py-3">
                  <p class="uppercase font-medium text-[#171717]">{{ $pay->payment_method ?? 'N/A' }}</p>
                  <p class="font-mono-code text-[11px] text-[#707070]">{{ $pay->transaction_id ?? '-' }}</p>
                </td>
                <td class="px-4 py-3 font-semibold text-[#24b47e]">&#2547;{{ number_format($pay->total_amount, 2) }}</td>
                <td class="px-4 py-3">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $pay->status === 'paid' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : ($pay->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                    {{ ucfirst($pay->status) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-[#707070]">{{ $pay->paid_at ? $pay->paid_at->format('d M Y, h:i A') : '-' }}</td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('admin.payments.invoice', $pay) }}" target="_blank" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#3ecf8e]/15 hover:border-[#3ecf8e] text-[#171717] transition inline-flex items-center gap-1.5">
                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-[#24b47e]"></i>
                    Invoice
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="px-4 py-8 text-center text-[#707070]">No subscription payments found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $payments->links() }}</div>
  </div>
@endsection
