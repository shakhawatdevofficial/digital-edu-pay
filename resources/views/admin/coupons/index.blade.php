@extends('admin.layouts.app')

@section('title', 'Coupons — Admin Panel')
@section('page_title', 'Coupons')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Coupons</h1>
            <p class="text-xs text-[#707070] mt-1">Manage discount coupons for subscription plans.</p>
        </div>
        <button type="button" onclick="openCouponModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] transition cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Coupon
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-[#3ecf8e]/10 border border-[#3ecf8e]/30 text-xs text-[#171717] flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#34b27b]"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Coupons Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Code</th>
                        <th class="py-3 px-4">Discount</th>
                        <th class="py-3 px-4">Plan</th>
                        <th class="py-3 px-4">Usage</th>
                        <th class="py-3 px-4">Per User</th>
                        <th class="py-3 px-4">Validity</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4 font-mono font-semibold text-[#171717]">
                                {{ $coupon->code }}
                            </td>
                            <td class="py-3 px-4 text-[#171717]">
                                @if($coupon->discount_type === 'percentage')
                                    {{ number_format($coupon->discount_value, 0) }}%
                                @else
                                    &#2547;{{ number_format($coupon->discount_value, 0) }}
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[#707070]">
                                {{ $coupon->plan ? $coupon->plan->name : 'All Plans' }}
                            </td>
                            <td class="py-3 px-4 text-[#707070]">
                                {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                            </td>
                            <td class="py-3 px-4 text-[#707070]">
                                {{ $coupon->per_user_limit ?? '∞' }}
                            </td>
                            <td class="py-3 px-4 text-[#707070]">
                                @if($coupon->start_date || $coupon->end_date)
                                    {{ $coupon->start_date ? $coupon->start_date->format('d M Y') : 'Any' }}
                                    &ndash;
                                    {{ $coupon->end_date ? $coupon->end_date->format('d M Y') : 'Any' }}
                                @else
                                    Always
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="relative inline-flex h-5 w-9 items-center rounded-full transition cursor-pointer {{ $coupon->status ? 'bg-[#3ecf8e]' : 'bg-[#dfdfdf]' }}"
                                            title="Toggle Status">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition {{ $coupon->status ? 'translate-x-4' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <button type="button"
                                        onclick='openCouponModal(@json($coupon))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete coupon {{ $coupon->code }}?">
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
                            <td colspan="8" class="py-8 text-center text-xs text-[#707070]">
                                No coupons found. Click "Add Coupon" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($coupons->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Coupon Modal -->
<div id="couponModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-lg overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="couponModalTitle" class="text-sm font-semibold text-[#171717]">Add Coupon</h3>
            <button type="button" onclick="closeCouponModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="couponForm" method="POST" action="{{ route('admin.coupons.store') }}" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="couponMethod" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Coupon Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" id="couponCode" required placeholder="e.g. SAVE20"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md uppercase focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Applicable Plan</label>
                    <select name="plan_id" id="couponPlanId"
                            class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                        <option value="">All Plans</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Discount Type <span class="text-red-500">*</span></label>
                    <select name="discount_type" id="couponDiscountType" required
                            class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                        <option value="flat">Flat (&#2547;)</option>
                        <option value="percentage">Percentage (%)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Discount Value <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="discount_value" id="couponDiscountValue" required
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Max Total Uses</label>
                    <input type="number" min="1" name="max_uses" id="couponMaxUses" placeholder="Unlimited"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Per User Limit</label>
                    <input type="number" min="1" name="per_user_limit" id="couponPerUserLimit" placeholder="Unlimited"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Start Date</label>
                    <input type="date" name="start_date" id="couponStartDate"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">End Date</label>
                    <input type="date" name="end_date" id="couponEndDate"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="status" id="couponStatus" value="1" checked
                       class="rounded border-[#dfdfdf] text-[#3ecf8e] focus:ring-[#3ecf8e]">
                <label for="couponStatus" class="font-medium text-[#171717]">Active</label>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeCouponModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] font-medium transition cursor-pointer">
                    Save Coupon
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCouponModal(coupon = null) {
        const modal = document.getElementById('couponModal');
        const form = document.getElementById('couponForm');
        const title = document.getElementById('couponModalTitle');
        const methodInput = document.getElementById('couponMethod');

        if (coupon) {
            title.textContent = 'Edit Coupon';
            form.action = '/admin/coupons/' + coupon.id;
            methodInput.value = 'PUT';

            document.getElementById('couponCode').value = coupon.code || '';
            document.getElementById('couponPlanId').value = coupon.plan_id || '';
            document.getElementById('couponDiscountType').value = coupon.discount_type || 'flat';
            document.getElementById('couponDiscountValue').value = coupon.discount_value || '';
            document.getElementById('couponMaxUses').value = coupon.max_uses || '';
            document.getElementById('couponPerUserLimit').value = coupon.per_user_limit || '';
            document.getElementById('couponStartDate').value = coupon.start_date ? coupon.start_date.substring(0, 10) : '';
            document.getElementById('couponEndDate').value = coupon.end_date ? coupon.end_date.substring(0, 10) : '';
            document.getElementById('couponStatus').checked = !!coupon.status;
        } else {
            title.textContent = 'Add Coupon';
            form.action = '{{ route('admin.coupons.store') }}';
            methodInput.value = 'POST';
            form.reset();
            document.getElementById('couponStatus').checked = true;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCouponModal() {
        const modal = document.getElementById('couponModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
