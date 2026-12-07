@extends('school.layouts.app')

@section('title', 'My Subscription — Institute Panel')
@section('page_title', 'Subscription')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">My Subscription</h1>
        <p class="text-xs text-[#707070] mt-1">Your current plan details, billing cycle, and remaining validity.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($subscription)
        @php
            $startsAt = $subscription->starts_at ?? $subscription->created_at;
            $endsAt = $subscription->ends_at ?? $startsAt->copy()->addMonth();
            $totalDays = max(1, $startsAt->diffInDays($endsAt));
            $remainingDays = now()->lt($endsAt) ? (int) now()->diffInDays($endsAt) : 0;
            $elapsedDays = max(0, $totalDays - $remainingDays);
            $progressPercent = min(100, max(0, round(($remainingDays / $totalDays) * 100)));
            $isActive = $subscription->status === 'active' && now()->lt($endsAt);
            $features = collect($subscription->plan?->features ?? []);
        @endphp

        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <!-- Top Plan Header -->
            <div class="p-6 border-b border-[#ededed] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-lg font-semibold text-[#171717]">{{ $subscription->plan?->name ?? 'N/A' }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                            {{ $isActive ? 'Active' : ucfirst($subscription->status) }}
                        </span>
                    </div>
                    <p class="text-xs text-emerald-600 font-medium mt-1">Student Range: {{ $subscription->student_range }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs text-[#707070]">Billing Period</p>
                    <p class="text-xs font-medium text-[#171717] mt-0.5">
                        {{ $startsAt->format('d M Y') }} &ndash; {{ $endsAt->format('d M Y') }}
                    </p>
                </div>
            </div>

            <!-- Validity Progress Bar -->
            <div class="p-6 border-b border-[#ededed] bg-[#fafafa]/50 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-medium text-[#171717]">Subscription Validity</span>
                    <span class="font-semibold {{ $remainingDays > 5 ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $remainingDays }} {{ $remainingDays === 1 ? 'day' : 'days' }} remaining (of {{ $totalDays }} days)
                    </span>
                </div>
                <div class="w-full h-2.5 bg-[#ededed] rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-300 {{ $isActive ? 'bg-emerald-600' : 'bg-gray-400' }}"
                         style="width: {{ $progressPercent }}%"></div>
                </div>
            </div>

            <!-- Pricing Details -->
            <div class="p-6 border-b border-[#ededed] grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-md border border-[#ededed] bg-[#fafafa]">
                    <p class="text-[11px] text-[#707070] uppercase tracking-wider">Monthly Fee</p>
                    <p class="text-lg font-bold text-[#171717] mt-1">&#2547;{{ number_format($subscription->monthly_fee, 0) }}</p>
                </div>
                <div class="p-4 rounded-md border border-[#ededed] bg-[#fafafa]">
                    <p class="text-[11px] text-[#707070] uppercase tracking-wider">Setup Charge</p>
                    <p class="text-lg font-bold text-[#171717] mt-1">&#2547;{{ number_format($subscription->setup_charge, 0) }}</p>
                </div>
            </div>

            <!-- Plan Features -->
            @if($features->isNotEmpty())
                <div class="p-6">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#707070] mb-3">Included Features</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($features as $feature)
                            <div class="flex items-center gap-2 text-xs text-[#171717] p-2.5 rounded-md border border-[#ededed] bg-white">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                                <span>{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-8 text-center space-y-3">
            <p class="text-sm font-medium text-[#171717]">No active subscription found</p>
            <p class="text-xs text-[#707070]">Choose a pricing plan to activate your school subscription.</p>
            <a href="{{ route('school.pricing-plans') }}"
               class="inline-flex items-center px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition">
                View Pricing Plans
            </a>
        </div>
    @endif

    <!-- Payment History -->
    <div class="space-y-3 pt-2">
        <div>
            <h2 class="text-base font-semibold text-[#171717]">Payment History</h2>
            <p class="text-xs text-[#707070]">View your subscription transactions and download invoices.</p>
        </div>

        <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                            <th class="py-3 px-4">Invoice</th>
                            <th class="py-3 px-4">Transaction ID</th>
                            <th class="py-3 px-4">Plan</th>
                            <th class="py-3 px-4">Discount</th>
                            <th class="py-3 px-4">Total Paid</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ededed] text-xs">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-[#fafafa]">
                                <td class="py-3 px-4 font-mono font-medium text-[#171717]">{{ $payment->invoice_number }}</td>
                                <td class="py-3 px-4 font-mono text-[#707070]">{{ $payment->transaction_id }}</td>
                                <td class="py-3 px-4 text-[#171717]">{{ $payment->plan?->name ?? 'N/A' }}</td>
                                <td class="py-3 px-4 text-emerald-600">
                                    @if($payment->discount_amount > 0)
                                        -&#2547;{{ number_format($payment->discount_amount, 0) }}
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($payment->total_amount, 0) }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                        {{ $payment->status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($payment->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('school.payments.invoice', $payment) }}"
                                       class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition">
                                        View Invoice
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-xs text-[#707070]">
                                    No payments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
                <div class="px-4 py-3 border-t border-[#ededed]">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
