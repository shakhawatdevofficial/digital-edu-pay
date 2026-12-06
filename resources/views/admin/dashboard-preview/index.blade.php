@extends('admin.layouts.app')

@section('title', 'Dashboard Preview')
@section('breadcrumb', 'Dashboard Preview')

@section('content')
  <div class="max-w-4xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Dashboard Preview</h1>
      <p class="text-sm text-[#707070] mt-0.5">Manage the "এক নজরে আপনার প্রতিষ্ঠানের হিসাব" section on the homepage.</p>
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

    <form method="POST" action="{{ route('admin.dashboard-preview.update') }}" enctype="multipart/form-data" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5">
      @csrf

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Title <span class="text-[#ff2201]">*</span></label>
        <input type="text" name="title" value="{{ old('title', $preview?->title) }}" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Description</label>
        <textarea name="description" rows="3" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">{{ old('description', $preview?->description) }}</textarea>
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Highlights (One per line)</label>
        <textarea name="highlights_text" rows="7" placeholder="রিয়েল-টাইম ফি সংগ্রহের চিত্র&#10;আদায় ও বকেয়ার সারসংক্ষেপ" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">{{ old('highlights_text', is_array($preview?->highlights) ? implode("\n", $preview->highlights) : '') }}</textarea>
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Preview Image (PNG / JPG / WEBP)</label>
        @if (!empty($preview?->image))
          <div class="mb-3 p-3 bg-[#fafafa] border border-[#ededed] rounded-md inline-block">
            <img src="{{ asset($preview->image) }}" alt="Dashboard Preview" class="h-36 w-auto object-contain" />
          </div>
        @endif
        <input type="file" name="image" accept="image/*" class="block w-full text-xs text-[#707070] file:mr-3 file:py-2 file:px-4 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-[#fafafa] file:text-[#171717] hover:file:bg-[#ededed]" />
      </div>

      <div class="pt-3 border-t border-[#ededed] flex justify-end">
        <button type="submit" class="px-5 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">
          Save Changes
        </button>
      </div>
    </form>
  </div>
@endsection
