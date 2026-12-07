@extends('admin.layouts.app')

@section('title', 'Subscriptions — Admin Panel')
@section('page_title', 'Subscriptions')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">School Subscriptions</h1>
            <p class="text-xs text-[#707070] mt-1">View, edit, and manage all school subscriptions.</p>
        </div>
        <button type="button" onclick="document.getElementById('customSubModal').classList.remove('hidden')" class="px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Custom Subscription
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-[#3ecf8e]/10 border border-[#3ecf8e]/30 text-xs text-[#171717] flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#34b27b]"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">School / User</th>
                        <th class="py-3 px-4">Plan</th>
                        <th class="py-3 px-4">Student Range</th>
                        <th class="py-3 px-4">Monthly Fee</th>
                        <th class="py-3 px-4">Setup Charge</th>
                        <th class="py-3 px-4">Period</th>
                        <th class="py-3 px-4">Remaining</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($subscriptions as $sub)
                        @php
                            $endsAt = $sub->ends_at ?? ($sub->starts_at ?? $sub->created_at)->copy()->addMonth();
                            $remainingDays = ($sub->status === 'active' && now()->lt($endsAt)) ? (int) now()->diffInDays($endsAt) : 0;
                        @endphp
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4">
                                <p class="font-medium text-[#171717]">{{ $sub->user?->name ?? 'N/A' }}</p>
                                <p class="text-[11px] text-[#707070]">{{ $sub->user?->email ?? '' }}</p>
                            </td>
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $sub->plan?->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $sub->student_range }}</td>
                            <td class="py-3 px-4 text-[#171717]">&#2547;{{ number_format($sub->monthly_fee, 0) }}</td>
                            <td class="py-3 px-4 text-[#171717]">&#2547;{{ number_format($sub->setup_charge, 0) }}</td>
                            <td class="py-3 px-4 text-[#707070]">
                                {{ $sub->starts_at?->format('d M Y') }} &ndash; {{ $endsAt->format('d M Y') }}
                            </td>
                            <td class="py-3 px-4 font-medium {{ $remainingDays > 5 ? 'text-[#24b47e]' : ($remainingDays > 0 ? 'text-amber-600' : 'text-[#707070]') }}">
                                @if($remainingDays > 0)
                                    {{ $remainingDays }} {{ $remainingDays === 1 ? 'day' : 'days' }} left
                                @else
                                    0 days
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $sub->status === 'active' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : ($sub->status === 'expired' ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600') }}">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                        onclick='openSubModal(@json($sub))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.subscriptions.destroy', $sub) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete this subscription?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-red-200 text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-xs text-[#707070]">
                                No subscriptions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subscriptions->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Edit Subscription Modal -->
<div id="subModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-lg overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 class="text-sm font-semibold text-[#171717]">Edit Subscription</h3>
            <button type="button" onclick="closeSubModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="subForm" method="POST" action="" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Plan <span class="text-red-500">*</span></label>
                    <select name="plan_id" id="subPlanId" required
                            class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Student Range</label>
                    <input type="text" name="student_range" id="subStudentRange"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Monthly Fee (&#2547;) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="monthly_fee" id="subMonthlyFee" required
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Setup Charge (&#2547;) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="setup_charge" id="subSetupCharge" required
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Start Date</label>
                    <input type="date" name="starts_at" id="subStartsAt"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">End Date</label>
                    <input type="date" name="ends_at" id="subEndsAt"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="subStatus" required
                        class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                    <option value="active">Active</option>
                    <option value="expired">Expired</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeSubModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] font-medium transition cursor-pointer">
                    Update Subscription
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSubModal(sub) {
        const modal = document.getElementById('subModal');
        const form = document.getElementById('subForm');

        form.action = '/admin/subscriptions/' + sub.id;
        document.getElementById('subPlanId').value = sub.plan_id || '';
        document.getElementById('subStudentRange').value = sub.student_range || '';
        document.getElementById('subMonthlyFee').value = sub.monthly_fee || 0;
        document.getElementById('subSetupCharge').value = sub.setup_charge || 0;
        document.getElementById('subStartsAt').value = sub.starts_at ? sub.starts_at.substring(0, 10) : '';
        document.getElementById('subEndsAt').value = sub.ends_at ? sub.ends_at.substring(0, 10) : '';
        document.getElementById('subStatus').value = sub.status || 'active';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSubModal() {
        const modal = document.getElementById('subModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection

<!-- Add Custom Subscription Modal -->
<div id="customSubModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
        <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 class="text-sm font-medium text-[#171717]">Add Custom Subscription</h3>
            <button type="button" onclick="document.getElementById('customSubModal').classList.add('hidden')" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.subscriptions.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">School / User *</label>
                    <select name="user_id" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
                        <option value="">Select School</option>
                        @foreach ($schools as $sch)
                            <option value="{{ $sch->id }}">{{ $sch->name }} ({{ $sch->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Plan *</label>
                    <select name="plan_id" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
                        @foreach ($plans as $pl)
                            <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Student Range *</label>
                    <input type="text" name="student_range" value="0–300 শিক্ষার্থী" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Billing Cycle *</label>
                    <select name="billing_cycle" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Monthly Fee *</label>
                    <input type="number" name="monthly_fee" value="2000" min="0" step="0.01" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Setup Charge</label>
                    <input type="number" name="setup_charge" value="0" min="0" step="0.01" class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Status *</label>
                    <select name="status" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
                        <option value="active">Active</option>
                        <option value="expired">Expired</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Starts At *</label>
                    <input type="date" name="starts_at" value="{{ now()->toDateString() }}" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Ends At *</label>
                    <input type="date" name="ends_at" value="{{ now()->addMonth()->toDateString() }}" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-[#ededed]">
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Paid Amount (BDT) *</label>
                    <input type="number" name="paid_amount" value="2000" min="0" step="0.01" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Payment Method *</label>
                    <select name="payment_method" required class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
                        <option value="cash">Cash</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('customSubModal').classList.add('hidden')" class="px-4 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
                <button type="submit" class="px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717]">Save Subscription</button>
            </div>
        </form>
    </div>
</div>
