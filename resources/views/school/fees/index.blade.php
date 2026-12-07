@extends('school.layouts.app')

@section('title', 'Fee Management — Institute Panel')
@section('page_title', 'Fee Management')

@section('content')
<div class="space-y-6">
    <!-- Header & Generate Form -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Fee Management</h1>
            <p class="text-xs text-[#707070] mt-1">Generate monthly student fees and track paid vs due collections.</p>
        </div>

        <form id="generateFeesForm" method="POST" action="{{ route('school.fees.generate') }}" onsubmit="const btn = document.getElementById('generateFeesBtn'); btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); btn.innerHTML = '<span class=\'inline-flex items-center gap-1.5\'><svg class=\'animate-spin h-3.5 w-3.5 text-white\' xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z\'></path></svg> Generating...</span>';" class="flex flex-wrap items-center gap-2 text-xs">
            @csrf
            <select name="month" required class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == now()->month ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
            <input type="number" name="year" value="{{ now()->year }}" min="2020" max="2100" required
                   class="w-24 px-3 py-2 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <button type="submit" id="generateFeesBtn"
                    {{ ($isDgepayConfigured ?? false) ? '' : 'disabled' }}
                    title="{{ ($isDgepayConfigured ?? false) ? 'Generate Monthly Fees' : 'আপনার DGEPay এখনো configure করা হয়নি (Your DGEPay is not configured yet)' }}"
                    class="px-4 py-2 rounded-md text-white font-medium transition {{ ($isDgepayConfigured ?? false) ? 'bg-emerald-600 hover:bg-emerald-700 cursor-pointer' : 'bg-gray-300 cursor-not-allowed' }}">
                Generate Monthly Fees
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Collected</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">&#2547;{{ number_format($totalCollected, 0) }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Cash Payment</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">&#2547;{{ number_format($totalCash, 0) }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Online Payment</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">&#2547;{{ number_format($totalOnline, 0) }}</p>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Due</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">&#2547;{{ number_format($totalDue, 0) }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('school.fees.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-center gap-2 text-xs">
        <select name="month" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Months</option>
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ ($month ?? '') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
            @endfor
        </select>
        <input type="number" name="year" value="{{ $year ?? now()->year }}" class="w-24 px-3 py-2 bg-white border border-[#dfdfdf] rounded-md">
        <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Classes</option>
            @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Status</option>
            <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="unpaid" {{ ($status ?? '') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
        </select>
        <button type="submit" class="px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">Filter</button>
    </form>

    <!-- Fees Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Class</th>
                        <th class="py-3 px-4">Month</th>
                        <th class="py-3 px-4">Fee / Discount</th>
                        <th class="py-3 px-4">Net Payable</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($fees as $fee)
                        <tr class="hover:bg-[#fafafa]">
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ $fee->invoice_number }}</td>
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $fee->student?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $fee->schoolClass?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ date('M', mktime(0, 0, 0, $fee->month, 1)) }} {{ $fee->year }}</td>
                            <td class="py-3 px-4 text-[#707070]">
                                &#2547;{{ number_format($fee->base_fee, 0) }}
                                @if($fee->discount_amount > 0)
                                    <span class="text-emerald-600">(-&#2547;{{ number_format($fee->discount_amount, 0) }})</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($fee->total_amount, 0) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $fee->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($fee->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                @if($fee->status !== 'paid')
                                    <button type="button"
                                            onclick="openPartialPayModal('{{ route('school.fees.partial-payment', $fee) }}', '{{ addslashes($fee->student?->name ?? 'Student') }}', {{ (float) $fee->total_amount }}, {{ (float) ($fee->paid_amount ?? 0) }})"
                                            class="px-2.5 py-1 text-[11px] font-medium rounded border border-emerald-200 bg-emerald-50/60 text-emerald-700 hover:bg-emerald-100 cursor-pointer">
                                        Receive Payment
                                    </button>
                                @endif
                                <form action="{{ route('school.fees.destroy', $fee) }}" method="POST" class="inline"
                                      data-confirm="Delete this fee invoice?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 text-[11px] font-medium rounded border border-red-200 text-red-600 hover:bg-red-50 cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-xs text-[#707070]">
                                No fee invoices found. Use "Generate Monthly Fees" above to create them.
                            </td>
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
<!-- Partial Payment Modal -->
<div id="partialPayModal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-white rounded-lg border border-[#dfdfdf] w-full max-w-md p-6 space-y-4 shadow-xl">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-semibold text-[#171717]">Receive Fee Payment</h3>
      <button type="button" onclick="closePartialPayModal()" class="text-[#707070] hover:text-[#171717] text-lg leading-none">&times;</button>
    </div>

    <div class="bg-[#fafafa] border border-[#ededed] rounded-md p-3 text-xs space-y-1">
      <div class="flex justify-between">
        <span class="text-[#707070]">Student:</span>
        <span id="ppStudentName" class="font-medium text-[#171717]"></span>
      </div>
      <div class="flex justify-between">
        <span class="text-[#707070]">Total Fee:</span>
        <span id="ppTotalFee" class="font-medium text-[#171717]"></span>
      </div>
      <div class="flex justify-between">
        <span class="text-[#707070]">Already Paid:</span>
        <span id="ppPaidFee" class="font-medium text-emerald-700"></span>
      </div>
      <div class="flex justify-between border-t border-[#ededed] pt-1">
        <span class="text-[#707070] font-medium">Remaining Due:</span>
        <span id="ppDueFee" class="font-semibold text-red-600"></span>
      </div>
    </div>

    <form id="partialPayForm" method="POST" action="" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1">Payment Amount (৳)</label>
        <input type="number" step="0.01" min="0.01" name="amount" id="ppAmountInput" required
               class="w-full px-3 py-2 text-sm border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]" />
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1">Payment Method</label>
        <select name="payment_method" class="w-full px-3 py-2 text-sm border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
          <option value="Cash">Cash</option>
          <option value="Bank Transfer">Bank Transfer</option>
          <option value="bKash / Mobile Banking">bKash / Mobile Banking</option>
        </select>
      </div>

      <div class="flex items-center justify-end gap-2 pt-2">
        <button type="button" onclick="closePartialPayModal()" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] text-[#525252] hover:bg-[#fafafa]">
          Cancel
        </button>
        <button type="submit" class="px-4 py-2 text-xs font-medium rounded-md bg-[#15803d] hover:bg-[#166534] text-white">
          Confirm Payment
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function openPartialPayModal(actionUrl, studentName, total, paid) {
    const due = Math.max(0, total - paid).toFixed(2);
    document.getElementById('partialPayForm').action = actionUrl;
    document.getElementById('ppStudentName').textContent = studentName;
    document.getElementById('ppTotalFee').textContent = '৳' + total.toFixed(2);
    document.getElementById('ppPaidFee').textContent = '৳' + paid.toFixed(2);
    document.getElementById('ppDueFee').textContent = '৳' + due;
    const input = document.getElementById('ppAmountInput');
    input.max = due;
    input.value = due;
    document.getElementById('partialPayModal').classList.remove('hidden');
  }

  function closePartialPayModal() {
    document.getElementById('partialPayModal').classList.add('hidden');
  }
</script>
@endsection
