@extends('admin.layouts.app')

@section('title', 'Institution Types')
@section('breadcrumb', 'Institution Types')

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
      'building-2' => 'Building (Schools)',
      'book-open' => 'Book Open (Colleges)',
      'sparkles' => 'Sparkles (Kindergartens)',
      'landmark' => 'Landmark (Madrasas)',
      'graduation-cap' => 'Graduation Cap',
      'school' => 'School',
      'award' => 'Award / Institute',
      'users' => 'Users / Coaching',
      'shield-check' => 'Shield Check',
      'globe' => 'Globe',
    ];
  @endphp

  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Institution Types</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage the "Who It's For" cards displayed on the homepage.</p>
      </div>
      <button type="button" onclick="openInstModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Institution Type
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
      @forelse ($items as $item)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="text-center space-y-2.5">
            <div class="w-12 h-12 rounded-full {{ $colorClasses[$item->color] ?? $colorClasses['indigo'] }} flex items-center justify-center mx-auto">
              <i data-lucide="{{ $item->icon }}" class="w-6 h-6"></i>
            </div>
            <h3 class="text-sm font-medium text-[#171717]">{{ $item->title }}</h3>
            <p class="text-xs text-[#707070] leading-relaxed">{{ $item->description }}</p>
          </div>

          <div class="pt-3 border-t border-[#ededed] flex items-center gap-2">
            <button
              type="button"
              onclick='openInstModal(@json($item))'
              class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.institution-types.destroy', $item) }}" data-confirm="Are you sure you want to delete '{{ $item->title }}'?">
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
          No institution types found. Click <strong>Add Institution Type</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=InstitutionTypeSeeder</code>.
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="instModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="instModalTitle" class="text-sm font-medium text-[#171717]">Add Institution Type</h3>
        <button type="button" onclick="closeInstModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="instForm" method="POST" action="{{ route('admin.institution-types.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="instMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Title</label>
            <input type="text" name="title" id="instTitle" required placeholder="e.g. Schools" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="instOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon</label>
            <div class="flex items-center gap-2">
              <div id="instIconPreviewBox" class="w-9 h-9 rounded-md bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center shrink-0">
                <i id="instIconPreview" data-lucide="building-2" class="w-4 h-4 text-[#171717]"></i>
              </div>
              <select name="icon" id="instIcon" onchange="updateIconPreview(this.value)" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
                @foreach ($iconOptions as $val => $label)
                  <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Icon Color</label>
            <select name="color" id="instColor" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="indigo">Indigo</option>
              <option value="purple">Purple</option>
              <option value="blue">Blue</option>
              <option value="emerald">Emerald</option>
              <option value="orange">Orange</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Card Image (PNG / JPG / WEBP)</label>
          <div id="instImagePreviewWrap" class="hidden mb-2">
            <img id="instImagePreview" src="" alt="Preview" class="h-20 w-auto rounded-md border border-[#dfdfdf] object-cover" />
          </div>
          <input type="file" name="image" id="instImage" accept="image/*" class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-[#fafafa] file:text-[#171717] hover:file:bg-[#ededed]" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Description</label>
          <textarea name="description" id="instDescription" rows="3" required placeholder="Short description..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeInstModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const instStoreUrl = @json(route('admin.institution-types.store'));
    const instUpdateBaseUrl = @json(url('/admin/institution-types'));

    function updateIconPreview(iconName) {
      const box = document.getElementById('instIconPreviewBox');
      box.innerHTML = `<i id="instIconPreview" data-lucide="${iconName}" class="w-4 h-4 text-[#171717]"></i>`;
      lucide.createIcons();
    }

    function openInstModal(item = null) {
      const form = document.getElementById('instForm');
      const methodInput = document.getElementById('instMethod');
      const title = document.getElementById('instModalTitle');

      if (item) {
        title.textContent = 'Edit Institution Type';
        form.action = `${instUpdateBaseUrl}/${item.id}`;
        methodInput.value = 'PUT';
        document.getElementById('instTitle').value = item.title || '';
        document.getElementById('instDescription').value = item.description || '';
        document.getElementById('instIcon').value = item.icon || 'building-2';
        document.getElementById('instColor').value = item.color || 'indigo';
        document.getElementById('instOrder').value = item.sort_order ?? 0;
        updateIconPreview(item.icon || 'building-2');
        const imgWrap = document.getElementById('instImagePreviewWrap');
        const imgEl = document.getElementById('instImagePreview');
        if (item.image) {
          imgEl.src = `/${item.image}`;
          imgWrap.classList.remove('hidden');
        } else {
          imgWrap.classList.add('hidden');
        }
      } else {
        title.textContent = 'Add Institution Type';
        form.action = instStoreUrl;
        methodInput.value = 'POST';
        document.getElementById('instImagePreviewWrap').classList.add('hidden');
        form.reset();
        updateIconPreview('building-2');
      }

      document.getElementById('instModal').classList.remove('hidden');
    }

    function closeInstModal() {
      document.getElementById('instModal').classList.add('hidden');
    }
  </script>
@endsection
