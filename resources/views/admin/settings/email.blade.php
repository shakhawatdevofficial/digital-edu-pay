@extends('admin.layouts.app')

@section('title', 'Email Settings')
@section('breadcrumb', 'Email Settings')

@section('content')
  <div class="max-w-3xl space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Email Settings</h1>
      <p class="text-sm text-[#707070] mt-0.5">Configure SMTP credentials in the database and send a test email.</p>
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

    <!-- SMTP Configuration Card -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h2 class="text-sm font-medium text-[#171717]">SMTP Configuration</h2>
        <span class="text-[11px] font-mono-code text-[#707070] bg-[#fafafa] px-2 py-0.5 rounded border border-[#ededed]">MAIL_MAILER={{ $mail['mailer'] }}</span>
      </div>

      <form method="POST" action="{{ route('admin.settings.email.update') }}" class="p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="mail_mailer" class="block text-xs font-medium text-[#171717] mb-1.5">Mail Driver (MAIL_MAILER)</label>
            <select id="mail_mailer" name="mail_mailer" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="smtp" {{ old('mail_mailer', $mail['mailer']) === 'smtp' ? 'selected' : '' }}>smtp</option>
              <option value="sendmail" {{ old('mail_mailer', $mail['mailer']) === 'sendmail' ? 'selected' : '' }}>sendmail</option>
              <option value="log" {{ old('mail_mailer', $mail['mailer']) === 'log' ? 'selected' : '' }}>log</option>
            </select>
          </div>

          <div>
            <label for="mail_encryption" class="block text-xs font-medium text-[#171717] mb-1.5">Encryption (MAIL_ENCRYPTION)</label>
            <select id="mail_encryption" name="mail_encryption" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
              <option value="tls" {{ old('mail_encryption', $mail['encryption']) === 'tls' ? 'selected' : '' }}>TLS</option>
              <option value="ssl" {{ old('mail_encryption', $mail['encryption']) === 'ssl' ? 'selected' : '' }}>SSL</option>
              <option value="null" {{ old('mail_encryption', $mail['encryption']) === 'null' || empty($mail['encryption']) ? 'selected' : '' }}>None (null)</option>
            </select>
          </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
          <div class="sm:col-span-2">
            <label for="mail_host" class="block text-xs font-medium text-[#171717] mb-1.5">SMTP Host (MAIL_HOST)</label>
            <input type="text" id="mail_host" name="mail_host" value="{{ old('mail_host', $mail['host']) }}" placeholder="smtp.gmail.com" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="mail_port" class="block text-xs font-medium text-[#171717] mb-1.5">Port (MAIL_PORT)</label>
            <input type="number" id="mail_port" name="mail_port" value="{{ old('mail_port', $mail['port']) }}" placeholder="587" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="mail_username" class="block text-xs font-medium text-[#171717] mb-1.5">Username (MAIL_USERNAME)</label>
            <input type="text" id="mail_username" name="mail_username" value="{{ old('mail_username', $mail['username']) }}" placeholder="noreply@digitaledupay.com" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="mail_password" class="block text-xs font-medium text-[#171717] mb-1.5">Password (MAIL_PASSWORD)</label>
            <input type="password" id="mail_password" name="mail_password" value="{{ old('mail_password', $mail['password']) }}" placeholder="••••••••" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="mail_from_address" class="block text-xs font-medium text-[#171717] mb-1.5">From Address (MAIL_FROM_ADDRESS)</label>
            <input type="email" id="mail_from_address" name="mail_from_address" value="{{ old('mail_from_address', $mail['from_address']) }}" required placeholder="noreply@digitaledupay.com" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>

          <div>
            <label for="mail_from_name" class="block text-xs font-medium text-[#171717] mb-1.5">From Name (MAIL_FROM_NAME)</label>
            <input type="text" id="mail_from_name" name="mail_from_name" value="{{ old('mail_from_name', $mail['from_name']) }}" required placeholder="Digital Edu Pay" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div class="pt-2 flex items-center justify-end border-t border-[#ededed]">
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="save" class="w-4 h-4"></i>
            Save SMTP Settings
          </button>
        </div>
      </form>
    </div>

    <!-- Send Test Email Card -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed]">
        <h2 class="text-sm font-medium text-[#171717]">Send Test Email</h2>
      </div>

      <form method="POST" action="{{ route('admin.settings.email.test') }}" class="p-6 flex flex-col sm:flex-row items-end gap-3">
        @csrf
        <div class="flex-1 w-full">
          <label for="test_email" class="block text-xs font-medium text-[#171717] mb-1.5">Recipient Email Address</label>
          <input type="email" id="test_email" name="test_email" value="{{ old('test_email') }}" required placeholder="test@example.com" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>
        <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] transition inline-flex items-center gap-1.5 shrink-0">
          <i data-lucide="send" class="w-4 h-4 text-[#24b47e]"></i>
          Send Test Mail
        </button>
      </form>
    </div>
  </div>
@endsection
