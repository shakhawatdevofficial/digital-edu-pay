@extends('parent.layouts.app')

@section('title', 'Dashboard — Parent Panel')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-xs text-[#707070] mt-1">Overview of your children's tuition fees and recent payments.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">My Children</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">{{ $childrenCount }}</p>
            <a href="{{ route('parent.children.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">View Children &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Due</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">&#2547;{{ number_format($totalDue, 0) }}</p>
            <a href="{{ route('parent.fees.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Pay Fees &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Total Paid</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">&#2547;{{ number_format($totalPaid, 0) }}</p>
            <a href="{{ route('parent.payments.history') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">Payment History &rarr;</a>
        </div>
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#707070]">Unread Alerts</p>
            <p class="text-2xl font-bold text-[#171717] mt-1">{{ $unreadNotifications }}</p>
            <a href="{{ route('parent.notifications.index') }}" class="text-[11px] text-emerald-600 hover:underline mt-2 inline-block">View Notifications &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Due Fees -->
        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#ededed] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[#171717]">Pending Due Fees</h2>
                <a href="{{ route('parent.fees.index') }}" class="text-xs text-emerald-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-[#ededed] text-xs">
                @forelse($dueFees as $fee)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-[#171717]">{{ $fee->student?->name }} ({{ $fee->schoolClass?->name }})</p>
                            <p class="text-[11px] text-[#707070]">{{ date('F Y', mktime(0, 0, 0, $fee->month, 1, $fee->year)) }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-amber-600">&#2547;{{ number_format($fee->total_amount, 0) }}</span>
                            <form action="{{ route('parent.fees.pay', $fee) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-medium cursor-pointer">
                                    Pay Now
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#707070]">No pending due fees.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#ededed] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[#171717]">Recent Payments</h2>
                <a href="{{ route('parent.payments.history') }}" class="text-xs text-emerald-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-[#ededed] text-xs">
                @forelse($recentPayments as $payment)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-medium text-[#171717]">{{ $payment->student?->name }} &ndash; {{ date('M Y', mktime(0, 0, 0, $payment->month, 1, $payment->year)) }}</p>
                            <p class="text-[11px] text-[#707070]">{{ ($payment->paid_at ?? $payment->updated_at)->format('d M Y, h:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-emerald-600">&#2547;{{ number_format($payment->total_amount, 0) }}</span>
                            <a href="{{ route('parent.fees.receipt', $payment) }}" class="px-2.5 py-1 rounded border border-[#dfdfdf] text-[11px] text-[#171717] hover:bg-[#fafafa]">
                                Invoice
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#707070]">No recent payments yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
