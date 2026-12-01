@extends('admin.layouts.app')

@section('title', 'Institution Category')
@section('breadcrumb', 'Institution Category')

@section('content')
  <div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Institution Category</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage institution categories with auto-generated slugs and status toggles.</p>
      </div>
      <button type="button" onclick="openCatModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Category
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

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
            <tr>
              <th class="px-5 py-3 font-medium">Institution Name</th>
              <th class="px-5 py-3 font-medium">Slug</th>
              <th class="px-5 py-3 font-medium">Status</th>
              <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-xs">
            @forelse ($categories as $cat)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-5 py-3.5 font-medium text-[#171717]">{{ $cat->name }}</td>
                <td class="px-5 py-3.5 font-mono-code text-[#707070]">{{ $cat->slug }}</td>
                <td class="px-5 py-3.5">
                  <form method="POST" action="{{ route('admin.institution-categories.toggle', $cat) }}" class="inline-flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <button type="submit" role="switch" aria-checked="{{ $cat->status ? 'true' : 'false' }}" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out {{ $cat->status ? 'bg-[#3ecf8e]' : 'bg-[#dfdfdf]' }}">
                      <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out {{ $cat->status ? 'translate-x-4' : 'translate-x-0' }}"></span>
                    </button>
                    <span class="text-[11px] font-medium {{ $cat->status ? 'text-[#24b47e]' : 'text-[#707070]' }}">
                      {{ $cat->status ? 'Active' : 'Inactive' }}
                    </span>
                  </form>
                </td>
                <td class="px-5 py-3.5 text-right space-x-1.5">
                  <button type="button" onclick='openCatModal(@json($cat))' class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] inline-flex items-center gap-1">
                    <i data-lucide="pencil" class="w-3 h-3 text-[#707070]"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.institution-categories.destroy', $cat) }}" class="inline" data-confirm="Delete category '{{ $cat->name }}'?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] inline-flex items-center">
                      <i data-lucide="trash-2" class="w-3 h-3"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-8 text-center text-[#707070]">No institution categories found. Click <strong>Add Category</strong> to create one.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($categories->hasPages())
        <div class="px-5 py-3 border-t border-[#ededed]">
          {{ $categories->links() }}
        </div>
      @endif
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="catModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-md w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="catModalTitle" class="text-sm font-medium text-[#171717]">Add Institution Category</h3>
        <button type="button" onclick="closeCatModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="catForm" method="POST" action="{{ route('admin.institution-categories.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="catMethod" value="POST" />

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Institution Name</label>
          <input type="text" name="name" id="catName" required placeholder="e.g. High School" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          <p class="text-[11px] text-[#9a9a9a] mt-1">Slug will be auto-generated on the backend.</p>
        </div>

        <div class="flex items-center justify-between pt-1">
          <span class="text-xs font-medium text-[#171717]">Active Status</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="status" id="catStatus" value="1" checked class="sr-only peer" />
            <div class="w-9 h-5 bg-[#dfdfdf] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#3ecf8e]"></div>
          </label>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeCatModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const catStoreUrl = @json(route('admin.institution-categories.store'));
    const catUpdateBaseUrl = @json(url('/admin/institution-categories'));

    function openCatModal(cat = null) {
      const form = document.getElementById('catForm');
      const methodInput = document.getElementById('catMethod');
      const title = document.getElementById('catModalTitle');

      if (cat) {
        title.textContent = 'Edit Institution Category';
        form.action = `${catUpdateBaseUrl}/${cat.id}`;
        methodInput.value = 'PUT';
        document.getElementById('catName').value = cat.name || '';
        document.getElementById('catStatus').checked = !!cat.status;
      } else {
        title.textContent = 'Add Institution Category';
        form.action = catStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        document.getElementById('catStatus').checked = true;
      }

      document.getElementById('catModal').classList.remove('hidden');
    }

    function closeCatModal() {
      document.getElementById('catModal').classList.add('hidden');
    }
  </script>
@endsection
