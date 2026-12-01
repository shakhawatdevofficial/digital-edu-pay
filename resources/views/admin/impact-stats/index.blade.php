@extends('admin.layouts.app')

@section('title', 'Our Impact')
@section('breadcrumb', 'Our Impact')

@section('content')
  @php
    $colorClasses = [
      'indigo' => 'bg-indigo-50 text-indigo-600',
      'purple' => 'bg-purple-50 text-purple-600',
      'blue' => 'bg-blue-50 text-blue-600',
      'emerald' => 'bg-emerald-50 text-emerald-600',
      'orange' => 'bg-orange-50 text-orange-500',
    ];
    $iconOptions = [
      'school' => 'School',
      'users' => 'Users',
      'shield-check' => 'Shield Check',
      'badge-check' => 'Badge Check',
      'trending-up' => 'Trending Up',
      'building-2' => 'Building',
      'credit-card' => 'Credit Card',
      'award' => 'Award',
      'check-circle-2' => 'Check Circle',
      'globe' => 'Globe',
    ];
  @endphp

  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Our Impact</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage the impact statistics displayed on the homepage.</p>
      </div>
      <button type="button" onclick="openStatModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Impact Stat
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
      @forelse ($stats as $stat)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-full {{ $colorClasses[$stat->color] ?? $colorClasses['indigo'] }} flex items-center justify-center mx-auto">
              <i data-lucide="{{ $stat->icon }}" class="w-6 h-6"></i>
            </div>
            <p class="text-2xl font-semibold text-[#171717]">{{ $stat->value }}</p>
            <p class="text-xs text-[#707070]">{{ $stat->label }}</p>
          </div>

          <div class="pt-3 border-t border-[#ededed] flex items-center gap-2">
            <button
              type="button"
              onclick='openStatModal(@json($stat))'
              class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.impact-stats.destroy', $stat) }}" data-confirm="Are you sure you want to delete '{{ $stat->label }}'?">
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
          No impact stats found. Click <strong>Add Impact Stat</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=ImpactStatSeeder</code>.
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="statModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="statModalTitle" class="text-sm font-medium text-[#171717]">Add Impact Stat</h3>
        <button type="button" onclick="closeStatModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="statForm" method="POST" action="{{ route('admin.impact-stats.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="statMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Stat Value</label>
            <input type="text" name="value" id="statValue" required placeholder="e.g. 100+" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Label</label>
            <input type="text" name="label" id="statLabel" required placeholder="e.g. Happy Schools" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon</label>
            <div class="flex items-center gap-2">
              <div id="statIconPreviewBox" class="w-9 h-9 rounded-md bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center shrink-0">
                <i data-lucide="school" class="w-4 h-4 text-[#171717]"></i>
              </div>
              <select name="icon" id="statIcon" onchange="updateStatIconPreview(this.value)" class="w-full px-2.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
                @foreach ($iconOptions as $val => $label)
                  <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Color</label>
            <select name="color" id="statColor" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="indigo">Indigo</option>
              <option value="blue">Blue</option>
              <option value="purple">Purple</option>
              <option value="emerald">Emerald</option>
              <option value="orange">Orange</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="statOrder" value="0" min="0" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeStatModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const statStoreUrl = @json(route('admin.impact-stats.store'));
    const statUpdateBaseUrl = @json(url('/admin/impact-stats'));

    function updateStatIconPreview(iconName) {
      const box = document.getElementById('statIconPreviewBox');
      box.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 text-[#171717]"></i>`;
      lucide.createIcons();
    }

    function openStatModal(stat = null) {
      const form = document.getElementById('statForm');
      const methodInput = document.getElementById('statMethod');
      const title = document.getElementById('statModalTitle');

      if (stat) {
        title.textContent = 'Edit Impact Stat';
        form.action = `${statUpdateBaseUrl}/${stat.id}`;
        methodInput.value = 'PUT';
        document.getElementById('statValue').value = stat.value || '';
        document.getElementById('statLabel').value = stat.label || '';
        document.getElementById('statIcon').value = stat.icon || 'school';
        document.getElementById('statColor').value = stat.color || 'indigo';
        document.getElementById('statOrder').value = stat.sort_order ?? 0;
        updateStatIconPreview(stat.icon || 'school');
      } else {
        title.textContent = 'Add Impact Stat';
        form.action = statStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        updateStatIconPreview('school');
      }

      document.getElementById('statModal').classList.remove('hidden');
    }

    function closeStatModal() {
      document.getElementById('statModal').classList.add('hidden');
    }
  </script>
@endsection
