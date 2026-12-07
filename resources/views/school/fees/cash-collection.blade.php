@extends('school.layouts.app')

@section('title', 'Cash Collection — Institute Panel')
@section('page_title', 'Cash Collection')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Cash Fee Collection</h1>
        <p class="text-xs text-[#707070] mt-1">Search a student, select unpaid monthly invoices, and collect payment in cash.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700 flex items-center justify-between gap-4">
            <span>{{ session('success') }}</span>
            @if(session('receipt_url'))
                <a href="{{ session('receipt_url') }}" target="_blank"
                   class="px-3 py-1 rounded bg-emerald-600 text-white font-medium hover:bg-emerald-700 shrink-0">
                    Print Receipt
                </a>
            @endif
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Vertical Dependent Filter Form + Public Payment Link -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <form method="GET" action="{{ route('school.cash-collection.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-3.5 text-xs">
        <div>
            <label class="block font-medium text-[#171717] mb-1">1. Select Class</label>
            <select name="class_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium text-[#171717] mb-1">2. Select Student Group</label>
            <select name="group_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
                <option value="">All Groups</option>
                @foreach($groups as $grp)
                    <option value="{{ $grp->id }}" {{ ($groupId ?? '') == $grp->id ? 'selected' : '' }}>{{ $grp->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium text-[#171717] mb-1">3. Select Student</label>
            <select name="student_id" onchange="this.form.submit()"
                    class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
                <option value="">-- Select Student --</option>
                @foreach($students as $st)
                    <option value="{{ $st->id }}" {{ ($selectedStudent?->id ?? '') == $st->id ? 'selected' : '' }}>
                        {{ $st->name }} (Roll: {{ $st->roll_number }} &ndash; {{ $st->schoolClass?->name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
        </div>
    </form>

        @if(!empty($institution))
            <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-3 text-xs">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#171717]">Public Payment Link</h2>
                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-medium">Shareable</span>
                </div>
                <p class="text-[#707070]">Share this link with parents or relatives so they can pay fees online without logging in.</p>
                <div class="p-2.5 rounded-md bg-[#fafafa] border border-[#ededed] font-mono text-[11px] text-[#171717] break-all">
                    {{ route('public.pay.show', $institution->slug) }}
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.pay.show', $institution->slug) }}'); this.textContent='Copied!';"
                            class="px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
                        Copy Payment Link
                    </button>
                    <a href="{{ route('public.pay.show', $institution->slug) }}" target="_blank"
                       class="px-3.5 py-2 rounded-md border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] font-medium">
                        Open Page
                    </a>
                </div>
            </div>
        @endif
    </div>

    @if($selectedStudent)
        <form method="POST" action="{{ route('school.cash-collection.collect') }}" class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            @csrf
            <div class="px-5 py-4 border-b border-[#ededed] bg-[#fafafa] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                <div>
                    <p class="text-sm font-semibold text-[#171717]">{{ $selectedStudent->name }}</p>
                    <p class="text-[#707070]">
                        Class: {{ $selectedStudent->schoolClass?->name ?? 'N/A' }} |
                        Roll: {{ $selectedStudent->roll_number }} |
                        Group: {{ $selectedStudent->studentGroup?->name ?? 'Regular' }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-[#707070]">Selected Total: </span>
                    <span id="cashTotalText" class="text-base font-bold text-emerald-600">&#2547;0</span>
                </div>
            </div>

            <div class="divide-y divide-[#ededed] text-xs">
                @forelse($unpaidFees as $fee)
                    <label class="flex items-center justify-between px-5 py-3.5 hover:bg-[#fafafa] cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="fee_ids[]" value="{{ $fee->id }}" data-amount="{{ $fee->total_amount }}"
                                   class="cash-fee-cb rounded border-[#dfdfdf] text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <p class="font-medium text-[#171717]">{{ date('F Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }}</p>
                                <p class="text-[11px] text-[#707070] font-mono">{{ $fee->invoice_number }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-[#171717]">&#2547;{{ number_format($fee->total_amount, 0) }}</p>
                            @if($fee->discount_amount > 0)
                                <p class="text-[10px] text-emerald-600">Discount: -&#2547;{{ number_format($fee->discount_amount, 0) }}</p>
                            @endif
                        </div>
                    </label>
                @empty
                    <div class="p-8 text-center text-xs text-[#707070]">
                        No unpaid monthly fees found for {{ $selectedStudent->name }}.
                    </div>
                @endforelse
            </div>

            @if($unpaidFees->isNotEmpty())
                <div class="px-5 py-4 border-t border-[#ededed] bg-[#fafafa] flex justify-end">
                    <button type="submit" class="px-5 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                        Collect Cash Payment
                    </button>
                </div>
            @endif
        </form>
    @endif
</div>

<script>
    document.querySelectorAll('.cash-fee-cb').forEach(cb => {
        cb.addEventListener('change', function () {
            let total = 0;
            document.querySelectorAll('.cash-fee-cb:checked').forEach(c => {
                total += Number(c.dataset.amount || 0);
            });
            document.getElementById('cashTotalText').textContent = '৳' + total.toLocaleString();
        });
    });
</script>
@endsection
