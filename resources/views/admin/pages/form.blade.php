@extends('admin.layouts.app')

@section('title', $page ? 'Edit Page' : 'Create Page')
@section('breadcrumb', $page ? 'Edit Page' : 'Create Page')

@section('content')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet" />

  <div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">{{ $page ? 'Edit Page' : 'Create New Page' }}</h1>
        <p class="text-sm text-[#707070] mt-0.5">Use the Summernote editor to design rich HTML content.</p>
      </div>
      <a href="{{ route('admin.pages.index') }}" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]">
        &larr; Back to Pages
      </a>
    </div>

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-[#ff2201]/10 border border-[#ff2201]/30 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-[#ff2201] shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form method="POST" action="{{ $page ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5">
      @csrf
      @if ($page)
        @method('PUT')
      @endif

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Page Title *</label>
          <input type="text" name="title" id="pageTitle" value="{{ old('title', $page?->title) }}" required placeholder="e.g. Privacy Policy" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Slug (Auto-generated)</label>
          <input type="text" name="slug" id="pageSlug" value="{{ old('slug', $page?->slug) }}" placeholder="privacy-policy" class="w-full px-3.5 py-2 text-sm bg-[#fafafa] border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Page Content</label>
        <textarea name="content" id="summernoteEditor">{{ old('content', $page?->content) }}</textarea>
      </div>

      <div class="flex items-center gap-2">
        <input type="checkbox" name="status" id="pageStatus" value="1" {{ old('status', $page?->status ?? true) ? 'checked' : '' }} class="rounded border-[#dfdfdf] accent-[#24b47e]" />
        <label for="pageStatus" class="text-xs font-medium text-[#171717] cursor-pointer">Active (Visible on public website)</label>
      </div>

      <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2.5">
        <a href="{{ route('admin.pages.index') }}" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</a>
        <button type="submit" class="px-5 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">
          {{ $page ? 'Update Page' : 'Create Page' }}
        </button>
      </div>
    </form>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#summernoteEditor').summernote({
        height: 320,
        placeholder: 'Write your page content here...'
      });
    });

    const titleInput = document.getElementById('pageTitle');
    const slugInput = document.getElementById('pageSlug');
    let slugEdited = {{ $page ? 'true' : 'false' }};

    slugInput?.addEventListener('input', () => { slugEdited = slugInput.value.trim() !== ''; });
    titleInput?.addEventListener('input', () => {
      if (!slugEdited) {
        slugInput.value = titleInput.value
          .toLowerCase()
          .trim()
          .replace(/[^a-z0-9\s-]/g, '')
          .replace(/\s+/g, '-')
          .replace(/-+/g, '-');
      }
    });
  </script>
@endsection
