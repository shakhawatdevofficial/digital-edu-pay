@extends('admin.layouts.app')

@section('title', 'Pricing Plans')
@section('breadcrumb', 'Pricing Plans')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Pricing Plans</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage homepage packages, student ranges, and features.</p>
      </div>
      <button type="button" onclick="openPlanModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Pricing Plan
      </button>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-[#ff2201]/10 border border-[#ff2201]/30 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-[#ff2201] shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <!-- Plans Grid -->
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5">
      @forelse ($plans as $plan)
        <div class="bg-white border {{ $plan->is_popular ? 'border-[#3ecf8e]' : 'border-[#dfdfdf]' }} rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="space-y-3">
            <div class="flex items-start justify-between gap-2">
              <div>
                <h3 class="font-medium text-base text-[#171717]">{{ $plan->name }}</h3>
                <p class="text-xs text-[#707070] mt-0.5">One Time: {{ $plan->setup_charge }}</p>
              </div>
              <div class="flex items-center gap-1">
                @if ($plan->is_popular)
                  <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-[#3ecf8e]/15 text-[#171717]">Popular</span>
                @endif
                @if ($plan->is_custom)
                  <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-[#171717] text-white">Custom</span>
                @endif
              </div>
            </div>

            @if (! $plan->is_custom && ! empty($plan->ranges))
              <div class="border-t border-[#ededed] pt-3 space-y-1.5">
                <div class="flex items-center justify-between mb-1">
                  <p class="text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Student Ranges</p>
                  <div class="inline-flex p-0.5 bg-[#ededed] rounded text-[10px] font-medium">
                    <button type="button" onclick="togglePlanCycle({{ $plan->id }}, 'monthly', this)"
                            class="plan-tab-{{ $plan->id }} px-2 py-0.5 rounded bg-white text-[#171717] shadow-xs cursor-pointer">
                      Monthly
                    </button>
                    <button type="button" onclick="togglePlanCycle({{ $plan->id }}, 'yearly', this)"
                            class="plan-tab-{{ $plan->id }} px-2 py-0.5 rounded text-[#707070] hover:text-[#171717] cursor-pointer">
                      Yearly
                    </button>
                  </div>
                </div>
                @foreach ($plan->ranges as $range)
                  <div class="flex items-center justify-between text-xs text-[#171717] bg-[#fafafa] px-2.5 py-1.5 rounded border border-[#ededed]">
                    <span>{{ $range['label'] }}</span>
                    <span class="font-medium price-monthly-{{ $plan->id }}">৳{{ number_format($range['price']) }}</span>
                    <span class="font-medium price-yearly-{{ $plan->id }} hidden">৳{{ number_format($range['yearly_price'] ?? ($range['price'] * 12)) }}</span>
                  </div>
                @endforeach
              </div>
            @elseif ($plan->subtitle)
              <p class="text-xs text-[#707070] border-t border-[#ededed] pt-3">{{ $plan->subtitle }}</p>
            @endif

            @if (! empty($plan->features))
              <div class="border-t border-[#ededed] pt-3 space-y-1">
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Features</p>
                <ul class="space-y-1 text-xs text-[#707070]">
                  @foreach ($plan->features as $feature)
                    <li class="flex items-center gap-1.5">
                      <i data-lucide="check" class="w-3.5 h-3.5 text-[#24b47e] shrink-0"></i>
                      <span>{{ $feature }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif
          </div>

          <div class="pt-3 border-t border-[#ededed] flex items-center justify-between gap-2">
            <button
              type="button"
              onclick='openPlanModal(@json($plan))'
              class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" data-confirm="Are you sure you want to delete '{{ $plan->name }}'? This action cannot be undone.">
              @csrf
              @method('DELETE')
              <button type="submit" class="py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] transition inline-flex items-center justify-center">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              </button>
            </form>
          </div>
        </div>
      @empty
        <div class="col-span-full bg-white border border-[#dfdfdf] rounded-lg p-8 text-center text-sm text-[#707070]">
          No pricing plans found. Click <strong>Add Pricing Plan</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=PlanSeeder</code>.
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add / Edit Plan Modal -->
  <div id="planModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-2xl w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="planModalTitle" class="text-sm font-medium text-[#171717]">Add Pricing Plan</h3>
        <button type="button" onclick="closePlanModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="planForm" method="POST" action="{{ route('admin.plans.store') }}" class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
        @csrf
        <input type="hidden" name="_method" id="planMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Plan Name</label>
            <input type="text" name="name" id="planName" required placeholder="e.g. Standard Plan" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">One Time Setup Charge (BDT)</label>
            <input type="number" name="setup_charge" id="planSetup" required min="0" placeholder="e.g. 3000" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Subtitle (Optional, for Custom Plan)</label>
            <input type="text" name="subtitle" id="planSubtitle" placeholder="e.g. Unlimited Students & Branches" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="planOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-6">
          <label class="inline-flex items-center gap-2 text-xs font-medium text-[#171717] cursor-pointer">
            <input type="checkbox" name="is_popular" id="planPopular" value="1" class="rounded border-[#dfdfdf] accent-[#3ecf8e]" />
            <span>Mark as Popular</span>
          </label>
          <label class="inline-flex items-center gap-2 text-xs font-medium text-[#171717] cursor-pointer">
            <input type="checkbox" name="is_custom" id="planCustom" value="1" class="rounded border-[#dfdfdf] accent-[#3ecf8e]" />
            <span>Custom / Enterprise Plan (Request a Quote)</span>
          </label>
        </div>

        <!-- Student Ranges -->
        <div class="pt-3 border-t border-[#ededed] space-y-2.5">
          <div class="flex items-center justify-between">
            <label class="text-xs font-medium text-[#171717]">Student Ranges &amp; Prices (Monthly / Yearly BDT)</label>
            <button type="button" onclick="addRangeRow()" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] inline-flex items-center gap-1">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Range
            </button>
          </div>
          <div class="flex items-center gap-2 text-[11px] font-medium text-[#707070] px-0.5">
            <span class="flex-1">Max Students</span>
            <span class="flex-1">Monthly (BDT)</span>
            <span class="flex-1">Yearly (BDT)</span>
            <span class="w-7"></span>
          </div>
          <div id="rangesContainer" class="space-y-2"></div>
        </div>

        <!-- Features -->
        <div class="pt-3 border-t border-[#ededed] space-y-2.5">
          <div class="flex items-center justify-between">
            <label class="text-xs font-medium text-[#171717]">Plan Features</label>
            <button type="button" onclick="addFeatureRow()" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] inline-flex items-center gap-1">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Feature
            </button>
          </div>
          <div id="featuresContainer" class="space-y-2"></div>
        </div>

        <div class="pt-3 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closePlanModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save Plan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function togglePlanCycle(planId, cycle, btn) {
      document.querySelectorAll('.plan-tab-' + planId).forEach(el => {
        el.className = 'plan-tab-' + planId + ' px-2 py-0.5 rounded text-[#707070] hover:text-[#171717] cursor-pointer';
      });
      btn.className = 'plan-tab-' + planId + ' px-2 py-0.5 rounded bg-white text-[#171717] shadow-xs cursor-pointer';

      document.querySelectorAll('.price-monthly-' + planId).forEach(el => {
        el.classList.toggle('hidden', cycle !== 'monthly');
      });
      document.querySelectorAll('.price-yearly-' + planId).forEach(el => {
        el.classList.toggle('hidden', cycle !== 'yearly');
      });
    }

    const storeUrl = @json(route('admin.plans.store'));
    const updateBaseUrl = @json(url('/admin/plans'));

    function addRangeRow(max = '', price = '', yearlyPrice = '') {
      const container = document.getElementById('rangesContainer');
      const row = document.createElement('div');
      row.className = 'flex items-center gap-2';
      row.innerHTML = `
        <input type="number" name="range_max[]" value="${max}" placeholder="Max Students" min="1" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
        <input type="number" name="range_prices[]" value="${price}" placeholder="Monthly" min="0" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
        <input type="number" name="range_yearly_prices[]" value="${yearlyPrice}" placeholder="Yearly" min="0" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
        <button type="button" onclick="this.parentElement.remove()" class="p-1.5 rounded border border-[#dfdfdf] text-[#ff2201] hover:bg-[#ff2201]/10">&times;</button>
      `;
      container.appendChild(row);
    }

    function addFeatureRow(value = '') {
      const container = document.getElementById('featuresContainer');
      const row = document.createElement('div');
      row.className = 'flex items-center gap-2';
      row.innerHTML = `
        <input type="text" name="features[]" value="${value}" placeholder="e.g. DigiPay Gateway" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
        <button type="button" onclick="this.parentElement.remove()" class="p-1.5 rounded border border-[#dfdfdf] text-[#ff2201] hover:bg-[#ff2201]/10">&times;</button>
      `;
      container.appendChild(row);
    }

    function openPlanModal(plan = null) {
      const form = document.getElementById('planForm');
      const methodInput = document.getElementById('planMethod');
      const title = document.getElementById('planModalTitle');

      document.getElementById('rangesContainer').innerHTML = '';
      document.getElementById('featuresContainer').innerHTML = '';

      if (plan) {
        title.textContent = 'Edit Pricing Plan';
        form.action = `${updateBaseUrl}/${plan.id}`;
        methodInput.value = 'PUT';
        document.getElementById('planName').value = plan.name || '';
        document.getElementById('planSetup').value = plan.setup_charge || '';
        document.getElementById('planSubtitle').value = plan.subtitle || '';
        document.getElementById('planOrder').value = plan.sort_order ?? 0;
        document.getElementById('planPopular').checked = !!plan.is_popular;
        document.getElementById('planCustom').checked = !!plan.is_custom;

        (plan.ranges || []).forEach(r => {
          const matches = (r.label || '').match(/\d+/g);
          const max = r.max_students ?? (matches ? matches[matches.length - 1] : '');
          addRangeRow(max, r.price, r.yearly_price ?? '');
        });
        (plan.features || []).forEach(f => addFeatureRow(f));
      } else {
        title.textContent = 'Add Pricing Plan';
        form.action = storeUrl;
        methodInput.value = 'POST';
        form.reset();
        addRangeRow('300', '2000', '20000');
        addFeatureRow('DigiPay Gateway');
      }

      document.getElementById('planModal').classList.remove('hidden');
    }

    function closePlanModal() {
      document.getElementById('planModal').classList.add('hidden');
    }
  </script>
@endsection
