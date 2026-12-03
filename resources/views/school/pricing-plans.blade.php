@extends('school.layouts.app')

@section('title', 'Pricing Plans')
@section('breadcrumb', 'Pricing Plans')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Pricing Plans</h1>
        <p class="text-sm text-[#707070] mt-0.5">Select your billing cycle and student range inside any plan.</p>
      </div>
      <div class="inline-flex p-1 bg-[#ededed] rounded-lg self-start">
        <button type="button" id="tabMonthly" onclick="setBillingCycle('monthly')"
                class="px-4 py-1.5 text-xs font-medium rounded-md bg-white text-[#171717] shadow-xs transition cursor-pointer">
          Monthly
        </button>
        <button type="button" id="tabYearly" onclick="setBillingCycle('yearly')"
                class="px-4 py-1.5 text-xs font-medium rounded-md text-[#707070] hover:text-[#171717] transition cursor-pointer">
          Yearly
        </button>
      </div>
    </div>

    <div id="schoolPricingGrid" class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch"></div>

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-[#707070]">
      <div class="space-y-1">
        <p class="font-medium text-[#171717]">* {{ (float) ($generalSetting?->vat_percentage ?? 5) }}% VAT will be applicable on all fees and charges</p>
        <p>* Each Add-on has a charge</p>
      </div>
      <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-md self-start sm:self-center">
        Billed Monthly via DGEPay
      </span>
    </div>
  </div>

  <script>
    const dbPlans = @json($plans);
    const plans = dbPlans.map(p => ({
      id: p.id,
      name: p.name,
      setup: p.setup_charge,
      popular: !!p.is_popular,
      selectedIdx: 0,
      ranges: p.ranges || [],
      features: p.features || []
    }));

    let billingCycle = 'monthly';

    function setBillingCycle(cycle) {
      billingCycle = cycle;
      const mBtn = document.getElementById('tabMonthly');
      const yBtn = document.getElementById('tabYearly');
      if (cycle === 'monthly') {
        mBtn.className = 'px-4 py-1.5 text-xs font-medium rounded-md bg-white text-[#171717] shadow-xs transition cursor-pointer';
        yBtn.className = 'px-4 py-1.5 text-xs font-medium rounded-md text-[#707070] hover:text-[#171717] transition cursor-pointer';
      } else {
        yBtn.className = 'px-4 py-1.5 text-xs font-medium rounded-md bg-white text-[#171717] shadow-xs transition cursor-pointer';
        mBtn.className = 'px-4 py-1.5 text-xs font-medium rounded-md text-[#707070] hover:text-[#171717] transition cursor-pointer';
      }
      renderSchoolPricing();
    }

    function getRangePrice(r) {
      return billingCycle === 'yearly' ? Number(r.yearly_price ?? (r.price * 12)) : Number(r.price ?? 0);
    }

    function renderSchoolPricing() {
      const grid = document.getElementById('schoolPricingGrid');
      if (!plans.length) {
        grid.innerHTML = '<div class="col-span-full bg-white border border-[#dfdfdf] rounded-lg p-8 text-center text-sm text-[#707070]">No pricing plans available right now.</div>';
        return;
      }

      grid.innerHTML = plans.map((plan, pIdx) => {
        const current = plan.ranges[plan.selectedIdx] || { label: '', price: 0 };
        return `
          <div class="flex flex-col bg-white rounded-lg border ${plan.popular ? 'border-emerald-500 ring-2 ring-emerald-500/15' : 'border-[#dfdfdf]'} p-6 relative">
            ${plan.popular ? '<span class="absolute -top-2.5 right-5 px-2.5 py-0.5 bg-emerald-600 text-white text-[10px] font-semibold uppercase tracking-wider rounded-full">Popular</span>' : ''}
            <div>
              <h3 class="font-semibold text-base text-[#171717]">${plan.name}</h3>
              <div class="mt-2.5 flex items-baseline gap-1">
                <span class="font-bold text-2xl text-[#171717]">${getRangePrice(current).toLocaleString()} BDT</span>
                <span class="text-xs font-medium text-[#707070]">/${billingCycle === 'yearly' ? 'YEAR' : 'MONTH'}</span>
              </div>
              <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded">
                One Time Charge: ${plan.setup}
              </p>
            </div>

            <div class="mt-5 pt-4 border-t border-[#ededed] space-y-2 flex-1">
              <p class="text-[11px] font-medium text-[#9a9a9a] uppercase tracking-wider mb-2">Select Student Range</p>
              ${plan.ranges.map((r, rIdx) => `
                <label class="flex items-center justify-between px-3 py-2 rounded-md border text-xs cursor-pointer transition ${rIdx === plan.selectedIdx ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 font-medium' : 'border-[#dfdfdf] hover:bg-[#fafafa] text-[#171717]'}">
                  <span class="flex items-center gap-2">
                    <input type="radio" name="range-${plan.id}" ${rIdx === plan.selectedIdx ? 'checked' : ''} onchange="selectSchoolRange(${pIdx}, ${rIdx})" class="accent-emerald-600" />
                    ${r.label}
                  </span>
                  <span>&#2547;${getRangePrice(r).toLocaleString()}</span>
                </label>
              `).join('')}

              <ul class="pt-3 space-y-1.5 text-xs text-[#707070]">
                ${plan.features.map(f => `<li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">&#10003;</span> ${f}</li>`).join('')}
              </ul>
            </div>

            <a href="{{ route('school.checkout') }}?plan_id=${plan.id}&range=${encodeURIComponent(current.label)}&billing_cycle=${billingCycle}" class="mt-6 w-full py-2 text-sm font-medium rounded-md text-center block transition ${plan.popular ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-[#171717] hover:bg-emerald-600 text-white'}">
              Choose Plan
            </a>
          </div>
        `;
      }).join('');
    }

    function selectSchoolRange(pIdx, rIdx) {
      plans[pIdx].selectedIdx = rIdx;
      renderSchoolPricing();
    }

    renderSchoolPricing();
  </script>
@endsection
