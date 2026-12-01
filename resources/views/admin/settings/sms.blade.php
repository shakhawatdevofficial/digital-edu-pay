@extends('admin.layouts.app')

@section('title', 'SMS Settings')
@section('breadcrumb', 'SMS Settings')

@section('content')
  <div class="max-w-3xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">SMS Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Configure GenNet Push SMS API (v3.0.0) credentials in the database.</p>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if (session('test_success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="send" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('test_success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-[#ff2201]/10 border border-[#ff2201]/30 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-[#ff2201] shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <!-- SMS Gateway Configuration Card -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h2 class="text-sm font-medium text-[#171717]">GenNet Push SMS API v3.0.0</h2>
        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-md bg-[#3ecf8e]/15 text-[#171717]">
          <i data-lucide="wallet" class="w-3.5 h-3.5 text-[#24b47e]"></i>
          Balance: <span id="smsBalanceText">Loading...</span>
        </span>
      </div>

      <form method="POST" action="{{ route('admin.settings.sms.update') }}" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label for="base_url" class="block text-xs font-medium text-[#171717] mb-1.5">API Base URL</label>
          <input
            type="url"
            id="base_url"
            name="base_url"
            value="{{ old('base_url', $sms['base_url']) }}"
            required
            placeholder="https://mobilesms.store"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"
          />
          <p class="text-[11px] text-[#9a9a9a] mt-1">Endpoints used: <code class="font-mono-code">/api/v3/send-sms</code>, <code class="font-mono-code">/api/v3/send-sms/bulk</code></p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="api_token" class="block text-xs font-medium text-[#171717] mb-1.5">API Token (api_token)</label>
            <input
              type="text"
              id="api_token"
              name="api_token"
              value="{{ old('api_token', $sms['api_token']) }}"
              required
              placeholder="Enter GenNet API token"
              class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"
            />
          </div>

          <div>
            <label for="sid" class="block text-xs font-medium text-[#171717] mb-1.5">Sender ID / Masking Name (sid)</label>
            <input
              type="text"
              id="sid"
              name="sid"
              value="{{ old('sid', $sms['sid']) }}"
              maxlength="20"
              required
              placeholder="e.g. DigitalEdu"
              class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"
            />
          </div>
        </div>

        <div class="pt-2 flex items-center justify-end border-t border-[#ededed]">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save SMS Settings
          </button>
        </div>
      </form>
    </div>

    <!-- Send Test SMS Card -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed]">
        <h2 class="text-sm font-medium text-[#171717]">Send Test SMS</h2>
      </div>

      <form method="POST" action="{{ route('admin.settings.sms.test') }}" class="p-6 space-y-4">
        @csrf
        <div>
          <label for="test_phone" class="block text-xs font-medium text-[#171717] mb-1.5">Recipient Phone Number</label>
          <input
            type="tel"
            id="test_phone"
            name="test_phone"
            value="{{ old('test_phone') }}"
            maxlength="11"
            minlength="11"
            pattern="01[3-9][0-9]{8}"
            inputmode="numeric"
            required
            placeholder="017XXXXXXXX"
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"
          />
        </div>

        <div>
          <label for="test_message" class="block text-xs font-medium text-[#171717] mb-1.5">Test Message</label>
          <textarea
            id="test_message"
            name="test_message"
            rows="2"
            maxlength="1000"
            required
            placeholder="Test SMS from Digital Edu Pay."
            class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"
          >{{ old('test_message', 'Test SMS from Digital Edu Pay.') }}</textarea>
        </div>

        <div class="flex justify-end">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="send" class="w-4 h-4 text-[#24b47e]"></i>
            Send Test SMS
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (async function () {
      const el = document.getElementById('smsBalanceText');
      if (!el) return;
      try {
        const res = await fetch(@json(route('admin.settings.sms.balance')), {
          headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        el.textContent = data.balance !== null && data.balance !== undefined
          ? `${Number(data.balance).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} SMS`
          : 'N/A';
      } catch (e) {
        el.textContent = 'N/A';
      }
    })();
  </script>
@endsection
