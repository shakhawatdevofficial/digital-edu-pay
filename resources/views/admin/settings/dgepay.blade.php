@extends('admin.layouts.app')

@section('title', 'DGEPay Settings')
@section('breadcrumb', 'DGEPay Settings')

@section('content')
  <div class="max-w-3xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">DGEPay Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Configure DGEPay merchant and API credentials in the database.</p>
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
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h2 class="text-sm font-medium text-[#171717]">DGEPay API &amp; Merchant Credentials</h2>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium px-2 py-0.5 rounded bg-[#fafafa] border border-[#ededed] text-[#707070]">
          {{ ucfirst($dgepay['environment']) }}
        </span>
      </div>

      <form method="POST" action="{{ route('admin.settings.dgepay.update') }}" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="environment" class="block text-xs font-medium text-[#171717] mb-1.5">Environment</label>
            <select id="environment" name="environment" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="sandbox" {{ old('environment', $dgepay['environment']) === 'sandbox' ? 'selected' : '' }}>Sandbox (UAT)</option>
              <option value="live" {{ old('environment', $dgepay['environment']) === 'live' ? 'selected' : '' }}>Live (Production)</option>
            </select>
          </div>

          <div>
            <label for="merchant_name" class="block text-xs font-medium text-[#171717] mb-1.5">Merchant Name</label>
            <input type="text" id="merchant_name" name="merchant_name" value="{{ old('merchant_name', $dgepay['merchant_name']) }}" required placeholder="MyBDwebsite Team" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="onboarded_number" class="block text-xs font-medium text-[#171717] mb-1.5">Onboarded Number</label>
            <input type="tel" id="onboarded_number" name="onboarded_number" value="{{ old('onboarded_number', $dgepay['onboarded_number']) }}" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required placeholder="01618121655" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="pin" class="block text-xs font-medium text-[#171717] mb-1.5">PIN</label>
            <input type="password" id="pin" name="pin" value="{{ old('pin', $dgepay['pin']) }}" required placeholder="1919" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div>
          <label for="merchant_panel_url" class="block text-xs font-medium text-[#171717] mb-1.5">Merchant Panel URL</label>
          <input type="url" id="merchant_panel_url" name="merchant_panel_url" value="{{ old('merchant_panel_url', $dgepay['merchant_panel_url']) }}" placeholder="https://merchant-uat.dgepay.net/" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label for="base_url" class="block text-xs font-medium text-[#171717] mb-1.5">API Base URL</label>
          <input type="url" id="base_url" name="base_url" value="{{ old('base_url', $dgepay['base_url']) }}" required placeholder="https://api-uat.dgepay.net/dipon/v3" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label for="client_id" class="block text-xs font-medium text-[#171717] mb-1.5">Client ID</label>
          <input type="text" id="client_id" name="client_id" value="{{ old('client_id', $dgepay['client_id']) }}" required placeholder="6dfa6e6e66d040b68648afaa6a95979e" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="client_secret_key" class="block text-xs font-medium text-[#171717] mb-1.5">Client Secret Key</label>
            <input type="text" id="client_secret_key" name="client_secret_key" value="{{ old('client_secret_key', $dgepay['client_secret_key']) }}" required placeholder="b6dc62fbfe887c52" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="client_api_key" class="block text-xs font-medium text-[#171717] mb-1.5">Client API Key</label>
            <input type="text" id="client_api_key" name="client_api_key" value="{{ old('client_api_key', $dgepay['client_api_key']) }}" required placeholder="8d89041569146d8b15b1c39b79f5070" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] font-mono-code focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="pt-2 flex items-center justify-end border-t border-[#ededed]">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save DGEPay Settings
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
