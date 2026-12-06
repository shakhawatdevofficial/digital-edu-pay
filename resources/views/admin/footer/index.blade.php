@extends('admin.layouts.app')

@section('title', 'Footer Settings')
@section('breadcrumb', 'Footer')

@section('content')
  <div class="max-w-5xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Footer Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Manage footer description, quick links, platform links, contact info, social links, and copyright text.</p>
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

    <form method="POST" action="{{ route('admin.footer.update') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-6">
      @csrf

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Footer Description (under Logo)</label>
        <textarea name="description" rows="2" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">{{ old('description', $footer?->description) }}</textarea>
      </div>

      <div class="grid md:grid-cols-2 gap-6 pt-2 border-t border-[#ededed]">
        <!-- Quick Links -->
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <label class="text-xs font-semibold text-[#171717]">দ্রুত লিংক (Quick Links)</label>
            <button type="button" onclick="addFooterLinkRow('quickLinksContainer', 'quick_labels[]', 'quick_urls[]')" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] transition">+ Add Link</button>
          </div>
          <div id="quickLinksContainer" class="space-y-2">
            @foreach ($footer?->quick_links ?? [] as $link)
              <div class="flex items-center gap-2">
                <input type="text" name="quick_labels[]" value="{{ $link['label'] ?? '' }}" placeholder="Label" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                <input type="text" name="quick_urls[]" value="{{ $link['url'] ?? '' }}" placeholder="URL (e.g. #features)" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                <button type="button" onclick="this.parentElement.remove()" class="p-1.5 text-[#ff2201] hover:bg-[#ff2201]/10 rounded">&times;</button>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Platform Links -->
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <label class="text-xs font-semibold text-[#171717]">প্ল্যাটফর্ম (Platform Links)</label>
            <button type="button" onclick="addFooterLinkRow('platformLinksContainer', 'platform_labels[]', 'platform_urls[]')" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] transition">+ Add Link</button>
          </div>
          <div id="platformLinksContainer" class="space-y-2">
            @foreach ($footer?->platform_links ?? [] as $link)
              <div class="flex items-center gap-2">
                <input type="text" name="platform_labels[]" value="{{ $link['label'] ?? '' }}" placeholder="Label" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                <input type="text" name="platform_urls[]" value="{{ $link['url'] ?? '' }}" placeholder="URL (e.g. /register)" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
                <button type="button" onclick="this.parentElement.remove()" class="p-1.5 text-[#ff2201] hover:bg-[#ff2201]/10 rounded">&times;</button>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="grid sm:grid-cols-3 gap-4 pt-2 border-t border-[#ededed]">
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Phone</label>
          <input type="text" name="phone" value="{{ old('phone', $footer?->phone) }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Email</label>
          <input type="text" name="email" value="{{ old('email', $footer?->email) }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Address</label>
          <input type="text" name="address" value="{{ old('address', $footer?->address) }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717]" />
        </div>
      </div>

      <!-- Social Links -->
      <div class="pt-2 border-t border-[#ededed] space-y-3">
        <div class="flex items-center justify-between">
          <label class="text-xs font-semibold text-[#171717]">আমাদের সাথে থাকুন (Social Media Links)</label>
          <button type="button" onclick="addSocialLinkRow()" class="px-2.5 py-1 text-xs font-medium rounded border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] transition">+ Add Social</button>
        </div>
        <div id="socialLinksContainer" class="space-y-2">
          @foreach ($footer?->social_links ?? [] as $sLink)
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
              <div class="w-8 h-8 rounded-md border border-[#dfdfdf] bg-[#fafafa] text-[#24b47e] flex items-center justify-center shrink-0">
                <i data-lucide="{{ $sLink['icon'] ?? 'globe' }}" class="w-4 h-4"></i>
              </div>
              <input type="text" name="social_icons[]" value="{{ $sLink['icon'] ?? '' }}" oninput="updateSocialRowIcon(this)" placeholder="Lucide icon (e.g. facebook, youtube, instagram)" class="w-full sm:w-1/3 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
              <input type="text" name="social_urls[]" value="{{ $sLink['url'] ?? '' }}" placeholder="URL (e.g. https://facebook.com/...)" class="w-full sm:w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
              <select name="social_statuses[]" class="px-2.5 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
                <option value="1" {{ ($sLink['status'] ?? true) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !($sLink['status'] ?? true) ? 'selected' : '' }}>Inactive</option>
              </select>
              <button type="button" onclick="this.parentElement.remove()" class="p-1.5 text-[#ff2201] hover:bg-[#ff2201]/10 rounded">&times;</button>
            </div>
          @endforeach
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[#171717] mb-1.5">Copyright Text</label>
        <input type="text" name="copyright_text" value="{{ old('copyright_text', $footer?->copyright_text) }}" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717]" />
      </div>

      <div class="pt-3 border-t border-[#ededed] flex justify-end">
        <button type="submit" class="px-5 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">
          Save Footer
        </button>
      </div>
    </form>
  </div>

  <script>
    function addFooterLinkRow(containerId, labelName, urlName) {
      const container = document.getElementById(containerId);
      const row = document.createElement('div');
      row.className = 'flex items-center gap-2';
      row.innerHTML = `
        <input type="text" name="${labelName}" placeholder="Label" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
        <input type="text" name="${urlName}" placeholder="URL" class="w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
        <button type="button" onclick="this.parentElement.remove()" class="p-1.5 text-[#ff2201] hover:bg-[#ff2201]/10 rounded">&times;</button>
      `;
      container.appendChild(row);
    }

    function addSocialLinkRow() {
      const container = document.getElementById('socialLinksContainer');
      const row = document.createElement('div');
      row.className = 'flex flex-wrap sm:flex-nowrap items-center gap-2';
      row.innerHTML = `
        <div class="w-8 h-8 rounded-md border border-[#dfdfdf] bg-[#fafafa] text-[#24b47e] flex items-center justify-center shrink-0">
          <i data-lucide="globe" class="w-4 h-4"></i>
        </div>
        <input type="text" name="social_icons[]" value="globe" oninput="updateSocialRowIcon(this)" placeholder="Lucide icon (e.g. facebook, youtube, instagram)" class="w-full sm:w-1/3 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
        <input type="text" name="social_urls[]" placeholder="URL (e.g. https://facebook.com/...)" class="w-full sm:w-1/2 px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
        <select name="social_statuses[]" class="px-2.5 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="1" selected>Active</option>
          <option value="0">Inactive</option>
        </select>
        <button type="button" onclick="this.parentElement.remove()" class="p-1.5 text-[#ff2201] hover:bg-[#ff2201]/10 rounded">&times;</button>
      `;
      container.appendChild(row);
      if (window.lucide) lucide.createIcons();
    }

    function updateSocialRowIcon(input) {
      const box = input.previousElementSibling;
      if (!box) return;
      const safe = (input.value || 'globe').trim() || 'globe';
      box.innerHTML = `<i data-lucide="${safe}" class="w-4 h-4"></i>`;
      if (window.lucide) lucide.createIcons();
    }
  </script>
@endsection
