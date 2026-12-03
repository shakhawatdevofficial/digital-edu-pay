@extends('school.layouts.app')

@section('title', 'Checkout')
@section('breadcrumb', 'Checkout')

@section('content')
  <div class="max-w-4xl space-y-6">
    @if(session('error'))
      <div class="p-3.5 rounded-md bg-red-50 border border-red-200 text-xs text-red-700 flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <div class="flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Checkout</h1>
        <p class="text-sm text-[#707070] mt-0.5">Review your selected package, student range, and billing summary.</p>
      </div>
      <a href="{{ route('school.pricing-plans') }}" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        Back to Plans
      </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
      <!-- Plan Details & Features -->
      <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
          <div>
            <h2 class="text-base font-semibold text-[#171717]">{{ $plan->name }}</h2>
            <p class="text-xs text-emerald-600 font-medium mt-0.5">Student Range: {{ $selectedRange['label'] }}</p>
          </div>
          @if ($plan->is_popular)
            <span class="px-2.5 py-0.5 text-[11px] font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Popular</span>
          @endif
        </div>

        <div class="p-6 space-y-4">
          <h3 class="text-xs font-medium uppercase tracking-wider text-[#9a9a9a]">Included Features</h3>
          <ul class="grid sm:grid-cols-2 gap-3 text-xs text-[#171717]">
            @forelse ($plan->features ?? [] as $feature)
              <li class="flex items-center gap-2 p-2.5 rounded-md bg-[#fafafa] border border-[#ededed]">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>{{ $feature }}</span>
              </li>
            @empty
              <li class="text-[#707070]">Standard platform features included.</li>
            @endforelse
          </ul>
        </div>
      </div>

      <!-- Billing Summary -->
      <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-[#ededed]">
          <h2 class="text-sm font-medium text-[#171717]">Order Summary</h2>
        </div>

        <div class="p-6 space-y-3 text-xs">
          <div class="flex justify-between text-[#707070]">
            <span>{{ ($billingCycle ?? 'monthly') === 'yearly' ? 'Yearly Fee' : 'Monthly Fee' }} ({{ $selectedRange['label'] }})</span>
            <span class="font-medium text-[#171717]">৳{{ number_format($monthlyPrice) }}</span>
          </div>
          <div class="flex justify-between text-[#707070]">
            <span>One-Time Setup Charge</span>
            <span class="font-medium text-[#171717]">৳{{ number_format($setupCharge) }}</span>
          </div>
          <div class="flex justify-between text-[#707070]">
            <span>VAT ({{ $vatPercentage }}%)</span>
            <span class="font-medium text-[#171717]">৳{{ number_format($vatAmount) }}</span>
          </div>

          <!-- Coupon Input -->
          <div class="pt-3 border-t border-[#ededed]">
            <label for="couponCodeInput" class="block text-[11px] font-medium text-[#707070] mb-1.5">Have a coupon?</label>
            <div class="flex gap-2">
              <input type="text" id="couponCodeInput" placeholder="Enter coupon code"
                     class="flex-1 min-w-0 px-3 py-1.5 text-xs border border-[#dfdfdf] rounded-md uppercase focus:outline-none focus:border-emerald-500">
              <button type="button" id="applyCouponBtn"
                      class="shrink-0 px-3 py-1.5 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                Apply
              </button>
            </div>
            <p id="couponFeedback" class="mt-1.5 text-[11px] hidden"></p>
          </div>

          <div id="discountRow" class="hidden flex justify-between text-emerald-600 font-medium">
            <span>Discount (<span id="appliedCouponCode"></span>)</span>
            <span>-৳<span id="discountAmountText">0</span></span>
          </div>

          <div class="pt-3 border-t border-[#ededed] flex justify-between text-sm font-semibold text-[#171717]">
            <span>Total Payable</span>
            <span class="text-emerald-600">৳<span id="totalPayableText">{{ number_format($totalPayable) }}</span></span>
          </div>

          <form id="paymentInitiateForm" method="POST" action="{{ route('school.payment.initiate') }}" class="mt-4">
            @csrf
            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
            <input type="hidden" name="range" value="{{ $selectedRange['label'] ?? '' }}">
            <input type="hidden" name="billing_cycle" value="{{ $billingCycle ?? 'monthly' }}">
            <input type="hidden" name="coupon_code" id="appliedCouponInput" value="">
            <button type="submit" id="proceedPaymentBtn" class="w-full py-2.5 px-4 text-sm font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition inline-flex items-center justify-center gap-2 cursor-pointer">
              <i data-lucide="credit-card" class="w-4 h-4"></i>
              <span>Proceed to Payment</span>
            </button>
          </form>
        </div>

        <script>
          document.getElementById('paymentInitiateForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('proceedPaymentBtn');
            if (btn) {
              btn.disabled = true;
              btn.classList.add('opacity-75', 'cursor-not-allowed');
              btn.innerHTML = '<svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Processing...</span>';
            }
          });

          document.getElementById('applyCouponBtn')?.addEventListener('click', async function () {
            const code = document.getElementById('couponCodeInput').value.trim();
            const feedback = document.getElementById('couponFeedback');
            const discountRow = document.getElementById('discountRow');
            const totalText = document.getElementById('totalPayableText');

            if (!code) {
              feedback.textContent = 'Please enter a coupon code.';
              feedback.className = 'mt-1.5 text-[11px] text-red-600';
              feedback.classList.remove('hidden');
              return;
            }

            try {
              const res = await fetch('{{ route('school.apply-coupon') }}', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'Accept': 'application/json'
                },
                body: JSON.stringify({
                  code: code,
                  plan_id: {{ $plan->id }},
                  total_payable: {{ $totalPayable }}
                })
              });

              const data = await res.json();

              if (!res.ok) {
                feedback.textContent = data.message || 'Unable to apply coupon.';
                feedback.className = 'mt-1.5 text-[11px] text-red-600';
                feedback.classList.remove('hidden');
                discountRow.classList.add('hidden');
                totalText.textContent = '{{ number_format($totalPayable) }}';
                return;
              }

              feedback.textContent = data.message;
              feedback.className = 'mt-1.5 text-[11px] text-emerald-600';
              feedback.classList.remove('hidden');

              document.getElementById('appliedCouponCode').textContent = data.code;
              document.getElementById('appliedCouponInput').value = data.code;
              document.getElementById('discountAmountText').textContent = Number(data.discount).toLocaleString();
              discountRow.classList.remove('hidden');
              totalText.textContent = Number(data.total_payable).toLocaleString();
            } catch (err) {
              feedback.textContent = 'Something went wrong. Please try again.';
              feedback.className = 'mt-1.5 text-[11px] text-red-600';
              feedback.classList.remove('hidden');
            }
          });
        </script>
      </div>
    </div>
  </div>
@endsection
