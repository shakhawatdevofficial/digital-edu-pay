@extends('school.layouts.app')

@section('title', 'Dashboard — Institute Panel')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-xs text-[#707070] mt-1">Real-time overview of your students, parents, fee collections, and subscription.</p>
        </div>
        @if($activeSubscription)
            <a href="{{ route('school.subscriptions') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-md bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ $activeSubscription->plan?->name }} ({{ (int) now()->diffInDays($activeSubscription->ends_at) }} days left)</span>
            </a>
        @else
            <a href="{{ route('school.pricing-plans') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-md bg-amber-50 border border-amber-200 text-xs font-medium text-amber-800">
                <span>No Active Plan &mdash; Choose Plan</span>
            </a>
        @endif
    </div>

    <!-- Month & Year Filter -->
    <form method="GET" action="{{ route('school.dashboard') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-3.5 flex flex-wrap items-center gap-2.5 text-xs">
        <span class="font-medium text-[#707070]">Filter by Period:</span>
        <select name="month" onchange="this.form.submit()" class="px-3 py-1.5 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
            <option value="">All Months</option>
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ ($month ?? '') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
            @endfor
        </select>
        <input type="number" name="year" value="{{ $year ?? now()->year }}" min="2020" max="2100"
               class="w-24 px-3 py-1.5 border border-[#dfdfdf] rounded-md bg-white focus:outline-none focus:border-emerald-500">
        <button type="submit" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer">
            Apply
        </button>
    </form>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Students</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">{{ $totalStudents }}</p>
            <a href="{{ route('school.students.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Manage Students &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Parents</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">{{ $totalParents }}</p>
            <a href="{{ route('school.parents.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Manage Parents &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Collected</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">&#2547;{{ number_format($totalCollected, 0) }}</p>
            <a href="{{ route('school.fees.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Fee Management &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Due</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">&#2547;{{ number_format($totalDue, 0) }}</p>
            <a href="{{ route('school.cash-collection.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Collect Cash &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Fee Collections -->
        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#ededed] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[#171717]">Recent Fee Collections</h2>
                <a href="{{ route('school.fees.index') }}" class="text-xs text-emerald-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-[#ededed] text-xs">
                @forelse($recentPayments as $fee)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-[#171717]">{{ $fee->student?->name }} ({{ $fee->schoolClass?->name }})</p>
                            <p class="text-[11px] text-[#707070]">
                                {{ date('M Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }} &bull; {{ $fee->payment_method ?? 'Paid' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-emerald-600">&#2547;{{ number_format($fee->total_amount, 0) }}</span>
                            <a href="{{ route('school.fees.receipt', $fee) }}" class="px-2.5 py-1 rounded border border-[#dfdfdf] text-[11px] text-[#171717] hover:bg-[#fafafa]">
                                Receipt
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#707070]">No fee collections recorded yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Pending Due Fees -->
        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#ededed] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[#171717]">Pending Due Fees</h2>
                <a href="{{ route('school.cash-collection.index') }}" class="text-xs text-emerald-600 hover:underline">Collect Cash</a>
            </div>
            <div class="divide-y divide-[#ededed] text-xs">
                @forelse($pendingDues as $due)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-[#171717]">{{ $due->student?->name }} ({{ $due->schoolClass?->name }})</p>
                            <p class="text-[11px] text-[#707070]">{{ date('F Y', mktime(0, 0, 0, $due->month, 1, $due->year)) }}</p>
                        </div>
                        <span class="font-semibold text-amber-600">&#2547;{{ number_format($due->total_amount, 0) }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#707070]">No pending due fees.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
