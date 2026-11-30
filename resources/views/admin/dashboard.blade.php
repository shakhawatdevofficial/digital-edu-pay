@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Overview</h1>
      <p class="text-sm text-[#707070] mt-0.5">Real-time school fee collection, dues, and expenditure ledger.</p>
    </div>
    <div class="flex items-center gap-2.5">
      <button type="button" class="px-3.5 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
        <i data-lucide="download" class="w-4 h-4 text-[#707070]"></i>
        Export Report
      </button>
      <button type="button" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Record Cash Payment
      </button>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Total Collection (Nov)</span>
        <i data-lucide="wallet" class="w-4 h-4 text-[#24b47e]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳8,45,000</p>
      <p class="text-xs text-[#24b47e] font-medium">+12.4% from last month</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Pending Dues</span>
        <i data-lucide="clock" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳1,20,000</p>
      <p class="text-xs text-[#707070]">84 students pending SMS</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Active Students</span>
        <i data-lucide="users" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">1,250</p>
      <p class="text-xs text-[#707070]">Across 12 classes</p>
    </div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-2">
      <div class="flex items-center justify-between text-xs text-[#707070]">
        <span>Monthly Expenses</span>
        <i data-lucide="receipt" class="w-4 h-4 text-[#707070]"></i>
      </div>
      <p class="text-2xl font-semibold tracking-tight text-[#171717]">৳2,15,000</p>
      <p class="text-xs text-[#707070]">Salary &amp; utilities</p>
    </div>
  </div>

  <!-- Recent Transactions & System Status -->
  <div class="grid lg:grid-cols-3 gap-6">
    <!-- Table -->
    <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h2 class="text-sm font-medium text-[#171717]">Recent Fee Payments</h2>
        <a href="#" class="text-xs font-medium text-[#24b47e] hover:underline">View all</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
            <tr>
              <th class="px-5 py-3 font-medium">Transaction ID</th>
              <th class="px-5 py-3 font-medium">Student</th>
              <th class="px-5 py-3 font-medium">Method</th>
              <th class="px-5 py-3 font-medium">Amount</th>
              <th class="px-5 py-3 font-medium">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-xs">
            <tr class="hover:bg-[#fafafa]">
              <td class="px-5 py-3.5 font-mono-code text-[#707070]">DEP-98421</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">Nusrat Jahan (Class 6)</td>
              <td class="px-5 py-3.5 text-[#707070]">bKash</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">৳1,500</td>
              <td class="px-5 py-3.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">Paid</span>
              </td>
            </tr>
            <tr class="hover:bg-[#fafafa]">
              <td class="px-5 py-3.5 font-mono-code text-[#707070]">DEP-98420</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">Arif Hossain (Class 8)</td>
              <td class="px-5 py-3.5 text-[#707070]">Bangla QR</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">৳2,000</td>
              <td class="px-5 py-3.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">Paid</span>
              </td>
            </tr>
            <tr class="hover:bg-[#fafafa]">
              <td class="px-5 py-3.5 font-mono-code text-[#707070]">DEP-98419</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">Tanvir Hasan (Class 9)</td>
              <td class="px-5 py-3.5 text-[#707070]">Office Cash</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">৳2,500</td>
              <td class="px-5 py-3.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">Paid</span>
              </td>
            </tr>
            <tr class="hover:bg-[#fafafa]">
              <td class="px-5 py-3.5 font-mono-code text-[#707070]">DEP-98418</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">Sadia Islam (Class 7)</td>
              <td class="px-5 py-3.5 text-[#707070]">Nagad</td>
              <td class="px-5 py-3.5 font-medium text-[#171717]">৳1,800</td>
              <td class="px-5 py-3.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#fafafa] border border-[#dfdfdf] text-[#707070] font-medium">Pending</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Gateway & SMS Status -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4">
      <h2 class="text-sm font-medium text-[#171717]">Integrations Status</h2>
      <div class="space-y-3 text-xs">
        <div class="p-3 rounded-md bg-[#fafafa] border border-[#ededed] flex items-center justify-between">
          <div>
            <p class="font-medium text-[#171717]">DigiPay API</p>
            <p class="text-[#707070]">bKash, Nagad, Bangla QR, Cards</p>
          </div>
          <span class="inline-flex items-center gap-1.5 text-[#24b47e] font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-[#3ecf8e]"></span>
            Connected
          </span>
        </div>

        <div class="p-3 rounded-md bg-[#fafafa] border border-[#ededed] flex items-center justify-between">
          <div>
            <p class="font-medium text-[#171717]">MyBD SMS Gateway</p>
            <p class="text-[#707070]">Auto fee &amp; due alerts</p>
          </div>
          <span class="inline-flex items-center gap-1.5 text-[#24b47e] font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-[#3ecf8e]"></span>
            Active
          </span>
        </div>

        <div class="p-3 rounded-md bg-[#fafafa] border border-[#ededed] space-y-1.5">
          <p class="font-medium text-[#171717]">School Payment Link</p>
          <p class="font-mono-code text-[11px] text-[#707070] truncate">{{ url('/pay/abc-school') }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
