@extends('parent.layouts.app')

@section('title', 'Parent Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Parent Overview</h1>
      <p class="text-sm text-[#707070] mt-0.5">View your child's tuition status, pay fees online, and download receipts.</p>
    </div>
    <button type="button" class="px-4 py-2 text-sm font-medium rounded-md bg-sky-600 hover:bg-sky-700 text-white transition inline-flex items-center gap-1.5 self-start sm:self-auto">
      <i data-lucide="credit-card" class="w-4 h-4"></i>
      Pay Tuition Fee
    </button>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Current Due (Nov)</span>
        <i data-lucide="clock" class="w-4 h-4 text-sky-600"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳500</p>
      <p class="text-xs text-sky-600 font-medium">Due by 15th November</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Total Paid (2026)</span>
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳5,000</p>
      <p class="text-xs text-[#707070]">10 months cleared</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Enrolled Children</span>
        <i data-lucide="users" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">1</p>
      <p class="text-xs text-[#707070]">Arif Hossain (Class 6 - A)</p>
    </div>
  </div>

  <!-- Recent Receipts -->
  <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
    <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
      <h2 class="text-sm font-medium text-[#171717]">Recent Payment History</h2>
      <a href="#" class="text-xs font-medium text-sky-600 hover:underline">View all</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
          <tr>
            <th class="px-5 py-3 font-medium">Receipt ID</th>
            <th class="px-5 py-3 font-medium">Month</th>
            <th class="px-5 py-3 font-medium">Method</th>
            <th class="px-5 py-3 font-medium">Amount</th>
            <th class="px-5 py-3 font-medium">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#ededed] text-xs">
          <tr class="hover:bg-[#fafafa]">
            <td class="px-5 py-3.5 font-mono-code text-[#707070]">RCP-88210</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">October 2026</td>
            <td class="px-5 py-3.5 text-[#707070]">bKash</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">৳500</td>
            <td class="px-5 py-3.5">
              <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-medium">Paid</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection
