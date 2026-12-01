@extends('admin.layouts.app')

@section('title', 'Features')
@section('breadcrumb', 'Features')

@section('content')
  @php
    $colorClasses = [
      'blue' => 'bg-blue-50 text-blue-600',
      'emerald' => 'bg-emerald-50 text-emerald-600',
      'orange' => 'bg-orange-50 text-orange-500',
      'indigo' => 'bg-indigo-50 text-indigo-600',
      'purple' => 'bg-purple-50 text-purple-600',
    ];
    $iconOptions = [
      'zap' => 'Zap (Lightning)',
      'shield-check' => 'Shield Check',
      'bell' => 'Bell (Notification)',
      'bar-chart-3' => 'Bar Chart (Reports)',
      'link-2' => 'Link',
      'wallet' => 'Wallet',
      'credit-card' => 'Credit Card',
      'lock' => 'Lock',
      'smartphone' => 'Smartphone',
      'receipt' => 'Receipt',
    ];
  @endphp

  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Platform Features</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage the "Powerful Features" cards displayed on the homepage.</p>
      </div>
      <button type="button" onclick="openFeatureModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Feature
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

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @forelse ($features as $feature)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="text-center space-y-2.5">
            <div class="w-12 h-12 rounded-full {{ $colorClasses[$feature->color] ?? $colorClasses['blue'] }} flex items-center justify-center mx-auto">
              <i data-lucide="{{ $feature->icon }}" class="w-6 h-6"></i>
            </div>
            <h3 class="text-sm font-medium text-[#171717]">{{ $feature->title }}</h3>
            <p class="text-xs text-[#707070] leading-relaxed">{{ $feature->description }}</p>
          </div>

          <div class="pt-3 border-t border-[#ededed] flex items-center gap-2">
            <button
              type="button"
              onclick='openFeatureModal(@json($feature))'
              class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.features.destroy', $feature) }}" data-confirm="Are you sure you want to delete '{{ $feature->title }}'?">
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
          No features found. Click <strong>Add Feature</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=FeatureSeeder</code>.
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="featureModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="featureModalTitle" class="text-sm font-medium text-[#171717]">Add Feature</h3>
        <button type="button" onclick="closeFeatureModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="featureForm" method="POST" action="{{ route('admin.features.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="featureMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Title</label>
            <input type="text" name="title" id="featureTitle" required placeholder="e.g. Online Fee Collection" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="featureOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon</label>
            <div class="flex items-center gap-2">
              <div id="featureIconPreviewBox" class="w-9 h-9 rounded-md bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center shrink-0">
                <i data-lucide="zap" class="w-4 h-4 text-[#171717]"></i>
              </div>
              <select name="icon" id="featureIcon" onchange="updateFeatureIconPreview(this.value)" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
                @foreach ($iconOptions as $val => $label)
                  <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon Color</label>
            <select name="color" id="featureColor" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="blue">Blue</option>
              <option value="emerald">Emerald</option>
              <option value="orange">Orange</option>
              <option value="indigo">Indigo</option>
              <option value="purple">Purple</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Description</label>
          <textarea name="description" id="featureDescription" rows="3" required placeholder="Short feature description..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeFeatureModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const featureStoreUrl = @json(route('admin.features.store'));
    const featureUpdateBaseUrl = @json(url('/admin/features'));

    function updateFeatureIconPreview(iconName) {
      const box = document.getElementById('featureIconPreviewBox');
      box.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 text-[#171717]"></i>`;
      lucide.createIcons();
    }

    function openFeatureModal(feature = null) {
      const form = document.getElementById('featureForm');
      const methodInput = document.getElementById('featureMethod');
      const title = document.getElementById('featureModalTitle');

      if (feature) {
        title.textContent = 'Edit Feature';
        form.action = `${featureUpdateBaseUrl}/${feature.id}`;
        methodInput.value = 'PUT';
        document.getElementById('featureTitle').value = feature.title || '';
        document.getElementById('featureDescription').value = feature.description || '';
        document.getElementById('featureIcon').value = feature.icon || 'zap';
        document.getElementById('featureColor').value = feature.color || 'blue';
        document.getElementById('featureOrder').value = feature.sort_order ?? 0;
        updateFeatureIconPreview(feature.icon || 'zap');
      } else {
        title.textContent = 'Add Feature';
        form.action = featureStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        updateFeatureIconPreview('zap');
      }

      document.getElementById('featureModal').classList.remove('hidden');
    }

    function closeFeatureModal() {
      document.getElementById('featureModal').classList.add('hidden');
    }
  </script>
@endsection
