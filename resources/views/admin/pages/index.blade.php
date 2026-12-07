@extends('admin.layouts.app')

@section('title', 'Pages')
@section('breadcrumb', 'Pages')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Pages</h1>
        <p class="text-sm text-[#707070] mt-0.5">Create and manage custom dynamic pages (e.g. About, Privacy Policy, Terms).</p>
      </div>
      <a href="{{ route('admin.pages.create') }}" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Page
      </a>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Title</th>
              <th class="px-4 py-3 font-medium">Slug / URL</th>
              <th class="px-4 py-3 font-medium">Status</th>
              <th class="px-4 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($pages as $page)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3 font-medium text-sm text-[#171717]">{{ $page->title }}</td>
                <td class="px-4 py-3 font-mono-code text-[#707070]">/page/{{ $page->slug }}</td>
                <td class="px-4 py-3">
                  <form method="POST" action="{{ route('admin.pages.toggle', $page) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-[11px] font-medium cursor-pointer {{ $page->status ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : 'bg-slate-100 text-slate-600' }}">
                      {{ $page->status ? 'Active' : 'Inactive' }}
                    </button>
                  </form>
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-1.5">
                    @if ($page->status)
                      <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#24b47e]" title="View Page">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                      </a>
                    @endif
                    <a href="{{ route('admin.pages.edit', $page) }}" class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]" title="Edit Page">
                      <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="Delete page '{{ $page->title }}'?" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201]" title="Delete Page">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-4 py-8 text-center text-[#707070]">No pages created yet. Click <strong>Add Page</strong> to create one.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $pages->links() }}</div>
  </div>
@endsection
