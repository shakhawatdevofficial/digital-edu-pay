@extends('admin.layouts.app')

@section('title', 'Banner Settings')
@section('breadcrumb', 'Banner')

@section('content')
  <div class="max-w-3xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Banner Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Customize the homepage hero banner, text, highlights, buttons, and background image.</p>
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
      <div class="px-6 py-4 border-b border-[#ededed]">
        <h2 class="text-sm font-medium text-[#171717]">Hero Banner Configuration</h2>
      </div>

      <form method="POST" action="{{ route('admin.banner.update') }}" enctype="multipart/form-data" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <!-- Banner Image -->
        <div class="p-4 rounded-md bg-[#fafafa] border border-[#ededed] space-y-3">
          <label for="banner_image" class="block text-xs font-medium text-[#171717]">Banner Background Image</label>
          <img id="bannerImagePreview" src="{{ asset($banner?->banner_image ?: 'assets/images/banner.png') }}" alt="Banner Preview" class="w-full h-40 object-cover rounded border border-[#dfdfdf]" />
          <input type="file" id="banner_image" name="banner_image" accept="image/*" data-preview="#bannerImagePreview" class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-white file:text-[#171717] hover:file:bg-[#ededed] cursor-pointer" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Top Badge Text</label>
          <input type="text" name="badge_text" value="{{ old('badge_text', $banner?->badge_text) }}" placeholder="Bangladesh's Trusted School Payment Solution" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Title Prefix</label>
            <input type="text" name="title_prefix" value="{{ old('title_prefix', $banner?->title_prefix ?? 'Digital Edu') }}" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Title Highlight (Purple)</label>
            <input type="text" name="title_highlight" value="{{ old('title_highlight', $banner?->title_highlight ?? 'Pay') }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Subtitle</label>
          <input type="text" name="subtitle" value="{{ old('subtitle', $banner?->subtitle) }}" placeholder="Simplify School Fee Collection & Accounts Management" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Description</label>
          <textarea name="description" rows="2" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">{{ old('description', $banner?->description) }}</textarea>
        </div>

        <!-- Highlights -->
        <div class="pt-2 border-t border-[#ededed] space-y-2.5">
          <div class="flex items-center justify-between">
            <label class="text-xs font-medium text-[#171717]">Banner Highlights (Checkmarks)</label>
            <button type="button" onclick="addHighlightRow()" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] inline-flex items-center gap-1">
              <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Highlight
            </button>
          </div>
          <div id="highlightsContainer" class="space-y-2">
            @foreach ($banner?->highlights ?? [] as $hl)
              <div class="flex items-center gap-2">
                <input type="text" name="highlights[]" value="{{ $hl }}" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
                <button type="button" onclick="this.parentElement.remove()" class="p-1.5 rounded border border-[#dfdfdf] text-[#ff2201] hover:bg-[#ff2201]/10">&times;</button>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Buttons -->
        <div class="pt-2 border-t border-[#ededed] grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Primary Button Text</label>
            <input type="text" name="primary_btn_text" value="{{ old('primary_btn_text', $banner?->primary_btn_text ?? 'Get Started Free') }}" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Primary Button URL</label>
            <input type="text" name="primary_btn_url" value="{{ old('primary_btn_url', $banner?->primary_btn_url ?? '#packages') }}" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Secondary Button Text</label>
            <input type="text" name="secondary_btn_text" value="{{ old('secondary_btn_text', $banner?->secondary_btn_text ?? 'Watch Demo') }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Secondary Button URL</label>
            <input type="text" name="secondary_btn_url" value="{{ old('secondary_btn_url', $banner?->secondary_btn_url ?? '#how-it-works') }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save Banner Settings
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function addHighlightRow(val = '') {
      const container = document.getElementById('highlightsContainer');
      const row = document.createElement('div');
      row.className = 'flex items-center gap-2';
      row.innerHTML = `
        <input type="text" name="highlights[]" value="${val}" placeholder="e.g. Online Fee Payment" class="flex-1 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
        <button type="button" onclick="this.parentElement.remove()" class="p-1.5 rounded border border-[#dfdfdf] text-[#ff2201] hover:bg-[#ff2201]/10">&times;</button>
      `;
      container.appendChild(row);
    }
  </script>
@endsection
