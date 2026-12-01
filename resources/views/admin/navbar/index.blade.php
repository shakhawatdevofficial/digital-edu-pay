@extends('admin.layouts.app')

@section('title', 'Navbar Settings')
@section('breadcrumb', 'Navbar')

@section('content')
  <div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Navbar Links</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage the navigation links displayed on the homepage header.</p>
      </div>
      <button type="button" onclick="openNavModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Link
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
              <th class="px-5 py-3 font-medium">Order</th>
              <th class="px-5 py-3 font-medium">Label</th>
              <th class="px-5 py-3 font-medium">URL / Target</th>
              <th class="px-5 py-3 font-medium">Style</th>
              <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-xs">
            @forelse ($items as $item)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-5 py-3.5 font-mono-code text-[#707070]">#{{ $item->sort_order }}</td>
                <td class="px-5 py-3.5 font-medium text-[#171717]">{{ $item->label }}</td>
                <td class="px-5 py-3.5 font-mono-code text-[#707070]">{{ $item->url }}</td>
                <td class="px-5 py-3.5">
                  @if ($item->is_active_pill)
                    <span class="px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">Active Pill</span>
                  @else
                    <span class="text-[#707070]">Standard Link</span>
                  @endif
                </td>
                <td class="px-5 py-3.5 text-right space-x-1.5">
                  <button type="button" onclick='openNavModal(@json($item))' class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] inline-flex items-center gap-1">
                    <i data-lucide="pencil" class="w-3 h-3 text-[#707070]"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.navbar.destroy', $item) }}" class="inline" data-confirm="Delete navbar link '{{ $item->label }}'?">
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
                <td colspan="5" class="px-5 py-8 text-center text-[#707070]">No navbar links found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($items->hasPages())
        <div class="px-5 py-3 border-t border-[#ededed]">
          {{ $items->links() }}
        </div>
      @endif
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="navModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-md w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="navModalTitle" class="text-sm font-medium text-[#171717]">Add Navbar Link</h3>
        <button type="button" onclick="closeNavModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="navForm" method="POST" action="{{ route('admin.navbar.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="navMethod" value="POST" />

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Label</label>
          <input type="text" name="label" id="navLabel" required placeholder="e.g. Features" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">URL / Section Anchor</label>
          <input type="text" name="url" id="navUrl" required placeholder="e.g. #features or https://..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div class="grid grid-cols-2 gap-4 items-center">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" id="navOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <label class="inline-flex items-center gap-2 text-xs font-medium text-[#171717] cursor-pointer pt-5">
            <input type="checkbox" name="is_active_pill" id="navPill" value="1" class="rounded border-[#dfdfdf] accent-[#3ecf8e]" />
            <span>Active Pill Style</span>
          </label>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeNavModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const navStoreUrl = @json(route('admin.navbar.store'));
    const navUpdateBaseUrl = @json(url('/admin/navbar'));

    function openNavModal(item = null) {
      const form = document.getElementById('navForm');
      const methodInput = document.getElementById('navMethod');
      const title = document.getElementById('navModalTitle');

      if (item) {
        title.textContent = 'Edit Navbar Link';
        form.action = `${navUpdateBaseUrl}/${item.id}`;
        methodInput.value = 'PUT';
        document.getElementById('navLabel').value = item.label || '';
        document.getElementById('navUrl').value = item.url || '';
        document.getElementById('navOrder').value = item.sort_order ?? 0;
        document.getElementById('navPill').checked = !!item.is_active_pill;
      } else {
        title.textContent = 'Add Navbar Link';
        form.action = navStoreUrl;
        methodInput.value = 'POST';
        form.reset();
      }

      document.getElementById('navModal').classList.remove('hidden');
    }

    function closeNavModal() {
      document.getElementById('navModal').classList.add('hidden');
    }
  </script>
@endsection
