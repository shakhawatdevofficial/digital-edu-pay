@extends('admin.layouts.app')

@section('title', 'How It Works')
@section('breadcrumb', 'How It Works')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">How It Works</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage the onboarding steps displayed on the homepage.</p>
      </div>
      <button type="button" onclick="openStepModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Step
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

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @forelse ($steps as $step)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="space-y-2.5">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-lg bg-[#3ecf8e]/15 text-[#171717] font-semibold text-sm flex items-center justify-center">
                {{ $step->step_number }}
              </div>
              <div class="w-9 h-9 rounded-lg bg-[#fafafa] border border-[#ededed] text-[#24b47e] flex items-center justify-center">
                <i data-lucide="{{ $step->icon ?: 'monitor' }}" class="w-4 h-4"></i>
              </div>
            </div>
            <h3 class="text-sm font-medium text-[#171717]">{{ $step->title }}</h3>
            <p class="text-xs text-[#707070] leading-relaxed">{{ $step->description }}</p>
          </div>

          <div class="pt-3 border-t border-[#ededed] flex items-center gap-2">
            <button
              type="button"
              onclick='openStepModal(@json($step))'
              class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.how-it-works.destroy', $step) }}" data-confirm="Are you sure you want to delete step '{{ $step->title }}'?">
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
          No steps found. Click <strong>Add Step</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=HowItWorkSeeder</code>.
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="stepModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="stepModalTitle" class="text-sm font-medium text-[#171717]">Add Step</h3>
        <button type="button" onclick="closeStepModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="stepForm" method="POST" action="{{ route('admin.how-it-works.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="stepMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Step Number</label>
            <input type="number" name="step_number" id="stepNumber" value="1" min="1" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="stepOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon (Lucide Icon Name) <span class="text-[#ff2201]">*</span></label>
          <div class="flex items-center gap-2.5">
            <div id="stepIconPreviewBox" class="w-10 h-10 rounded-md border border-[#dfdfdf] bg-[#fafafa] text-[#24b47e] flex items-center justify-center shrink-0">
              <i data-lucide="monitor" class="w-5 h-5"></i>
            </div>
            <input type="text" name="icon" id="stepIcon" required oninput="updateStepIconPreview(this.value)" placeholder="e.g. monitor, users, calendar-days, credit-card, trending-up" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Title</label>
          <input type="text" name="title" id="stepTitle" required placeholder="e.g. Pick Your Package" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Description</label>
          <textarea name="description" id="stepDescription" rows="3" required placeholder="Short step description..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeStepModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save Step</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const stepStoreUrl = @json(route('admin.how-it-works.store'));
    const stepUpdateBaseUrl = @json(url('/admin/how-it-works'));

    function openStepModal(step = null) {
      const form = document.getElementById('stepForm');
      const methodInput = document.getElementById('stepMethod');
      const title = document.getElementById('stepModalTitle');

      if (step) {
        title.textContent = 'Edit Step';
        form.action = `${stepUpdateBaseUrl}/${step.id}`;
        methodInput.value = 'PUT';
        document.getElementById('stepNumber').value = step.step_number ?? 1;
        document.getElementById('stepOrder').value = step.sort_order ?? 0;
        document.getElementById('stepIcon').value = step.icon || 'monitor';
        document.getElementById('stepTitle').value = step.title || '';
        document.getElementById('stepDescription').value = step.description || '';
        updateStepIconPreview(step.icon || 'monitor');
      } else {
        title.textContent = 'Add Step';
        form.action = stepStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        updateStepIconPreview('monitor');
      }

      document.getElementById('stepModal').classList.remove('hidden');
    }

    function updateStepIconPreview(iconName) {
      const box = document.getElementById('stepIconPreviewBox');
      if (!box) return;
      const safeIcon = (iconName || 'monitor').trim() || 'monitor';
      box.innerHTML = `<i data-lucide="${safeIcon}" class="w-5 h-5"></i>`;
      if (window.lucide) lucide.createIcons();
    }

    function closeStepModal() {
      document.getElementById('stepModal').classList.add('hidden');
    }
  </script>
@endsection
