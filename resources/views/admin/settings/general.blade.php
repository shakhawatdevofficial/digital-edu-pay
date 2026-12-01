@extends('admin.layouts.app')

@section('title', 'General Settings')
@section('breadcrumb', 'General Settings')

@section('content')
  <div class="max-w-3xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">General Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Manage website title, logo, favicon, and SEO meta tags.</p>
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
        <h2 class="text-sm font-medium text-[#171717]">Branding &amp; SEO Configuration</h2>
      </div>

      <form method="POST" action="{{ route('admin.settings.general.update') }}" enctype="multipart/form-data" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="site_title" class="block text-xs font-medium text-[#171717] mb-1.5">Website Title</label>
            <input type="text" id="site_title" name="site_title" value="{{ old('site_title', $general['site_title']) }}" required placeholder="Digital Edu Pay" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label for="vat_percentage" class="block text-xs font-medium text-[#171717] mb-1.5">VAT Percentage (%)</label>
            <input type="number" step="0.01" min="0" max="100" id="vat_percentage" name="vat_percentage" value="{{ old('vat_percentage', $general['vat_percentage']) }}" required placeholder="5" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
          <div class="p-4 rounded-md bg-[#fafafa] border border-[#ededed] space-y-3">
            <label for="logo" class="block text-xs font-medium text-[#171717]">Website Logo</label>
            <img id="logoPreview" src="{{ asset($general['logo']) }}" alt="Website Logo" class="h-12 w-auto object-contain bg-white p-1.5 rounded border border-[#dfdfdf]" />
            <input type="file" id="logo" name="logo" accept="image/*" data-preview="#logoPreview" class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-white file:text-[#171717] hover:file:bg-[#ededed] cursor-pointer" />
          </div>

          <div class="p-4 rounded-md bg-[#fafafa] border border-[#ededed] space-y-3">
            <label for="favicon" class="block text-xs font-medium text-[#171717]">Favicon</label>
            <img id="faviconPreview" src="{{ asset($general['favicon']) }}" alt="Favicon" class="h-12 w-12 object-contain bg-white p-1.5 rounded border border-[#dfdfdf]" />
            <input type="file" id="favicon" name="favicon" accept="image/*,.ico,.jfif" data-preview="#faviconPreview" class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-white file:text-[#171717] hover:file:bg-[#ededed] cursor-pointer" />
          </div>
        </div>

        <div class="pt-2 border-t border-[#ededed] space-y-4">
          <h3 class="text-xs font-medium uppercase tracking-wider text-[#9a9a9a]">SEO Meta Tags</h3>

          <div>
            <label for="meta_title" class="block text-xs font-medium text-[#171717] mb-1.5">Meta Title</label>
            <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $general['meta_title']) }}" placeholder="Digital Edu Pay — Smart School Fee & Accounts Management" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="meta_description" class="block text-xs font-medium text-[#171717] mb-1.5">Meta Description</label>
            <textarea id="meta_description" name="meta_description" rows="3" placeholder="Describe your platform for search engines..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">{{ old('meta_description', $general['meta_description']) }}</textarea>
          </div>

          <div>
            <label for="meta_keywords" class="block text-xs font-medium text-[#171717] mb-1.5">Meta Keywords</label>
            <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $general['meta_keywords']) }}" placeholder="school fee payment, bangla qr, edtech bangladesh, digital edu pay" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
            <p class="text-[11px] text-[#9a9a9a] mt-1">Separate keywords with commas.</p>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-end border-t border-[#ededed]">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save General Settings
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
