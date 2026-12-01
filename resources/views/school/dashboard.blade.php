@extends('school.layouts.app')

@section('title', 'School Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">School Overview</h1>
      <p class="text-sm text-[#707070] mt-0.5">Manage student fees, offline cash entries, and monthly accounts.</p>
    </div>
    <div class="flex items-center gap-2.5">
      <button type="button" class="px-3.5 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
        <i data-lucide="download" class="w-4 h-4 text-[#707070]"></i>
        Export Report
      </button>
      <button type="button" class="px-4 py-2 text-sm font-medium rounded-md bg-indigo-600 hover:bg-indigo-700 text-white transition inline-flex items-center gap-1.5">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Collect Fee
      </button>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Today's Collection</span>
        <i data-lucide="wallet" class="w-4 h-4 text-indigo-600"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳45,200</p>
      <p class="text-xs text-indigo-600 font-medium">124 students paid</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Monthly Dues</span>
        <i data-lucide="clock" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳18,500</p>
      <p class="text-xs text-[#707070]">37 pending SMS</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Total Students</span>
        <i data-lucide="users" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">480</p>
      <p class="text-xs text-[#707070]">Active enrolled</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Monthly Expenses</span>
        <i data-lucide="receipt" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳12,000</p>
      <p class="text-xs text-[#707070]">Salary &amp; utilities</p>
    </div>
  </div>

  <!-- Recent Fee Payments -->
  <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
    <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
      <h2 class="text-sm font-medium text-[#171717]">Recent Student Payments</h2>
      <a href="#" class="text-xs font-medium text-indigo-600 hover:underline">View all</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
          <tr>
            <th class="px-5 py-3 font-medium">Student ID</th>
            <th class="px-5 py-3 font-medium">Name</th>
            <th class="px-5 py-3 font-medium">Method</th>
            <th class="px-5 py-3 font-medium">Amount</th>
            <th class="px-5 py-3 font-medium">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#ededed] text-xs">
          <tr class="hover:bg-[#fafafa]">
            <td class="px-5 py-3.5 font-mono-code text-[#707070]">#1041</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">Nusrat Jahan (Class 6 - A)</td>
            <td class="px-5 py-3.5 text-[#707070]">bKash</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">৳500</td>
            <td class="px-5 py-3.5">
              <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-medium">Paid</span>
            </td>
          </tr>
          <tr class="hover:bg-[#fafafa]">
            <td class="px-5 py-3.5 font-mono-code text-[#707070]">#1042</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">Arif Hossain (Class 6 - A)</td>
            <td class="px-5 py-3.5 text-[#707070]">Office Cash</td>
            <td class="px-5 py-3.5 font-medium text-[#171717]">৳500</td>
            <td class="px-5 py-3.5">
              <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-medium">Paid</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection
