@extends('school.layouts.app')

@section('title', 'Email Settings — Institute Panel')
@section('page_title', 'Email Settings')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Email Settings</h1>
        <p class="text-xs text-[#707070] mt-1">Configure your school's SMTP credentials and send a test email.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('school.settings.email.update') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-4 text-xs">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between pb-3 border-b border-[#ededed]">
            <h2 class="text-sm font-semibold text-[#171717]">SMTP Configuration</h2>
            <span class="px-2 py-0.5 rounded bg-[#fafafa] border border-[#ededed] font-mono text-[11px] text-[#707070]">MAIL_MAILER=smtp</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-[#171717] mb-1">Mail Driver</label>
                <select name="mail_mailer" class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    <option value="smtp" {{ old('mail_mailer', $setting?->mail_mailer) === 'smtp' ? 'selected' : '' }}>smtp</option>
                    <option value="sendmail" {{ old('mail_mailer', $setting?->mail_mailer) === 'sendmail' ? 'selected' : '' }}>sendmail</option>
                </select>
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">Encryption</label>
                <select name="mail_encryption" class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    <option value="tls" {{ old('mail_encryption', $setting?->mail_encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                    <option value="ssl" {{ old('mail_encryption', $setting?->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                    <option value="" {{ old('mail_encryption', $setting?->mail_encryption) === '' ? 'selected' : '' }}>None</option>
                </select>
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">SMTP Host</label>
                <input type="text" name="mail_host" value="{{ old('mail_host', $setting?->mail_host) }}" required placeholder="smtp.example.com"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">Port</label>
                <input type="number" name="mail_port" value="{{ old('mail_port', $setting?->mail_port ?? 587) }}" required
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">Username</label>
                <input type="text" name="mail_username" value="{{ old('mail_username', $setting?->mail_username) }}"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">Password</label>
                <input type="password" name="mail_password" value="{{ old('mail_password', $setting?->mail_password) }}"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">From Address</label>
                <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $setting?->mail_from_address) }}" required
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">From Name</label>
                <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $setting?->mail_from_name) }}" required
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <div class="pt-3 border-t border-[#ededed] flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                Save SMTP Settings
            </button>
        </div>
    </form>

    <!-- Test Email -->
    <form method="POST" action="{{ route('school.settings.email.test') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-3 text-xs">
        @csrf
        <h2 class="text-sm font-semibold text-[#171717]">Send Test Email</h2>
        <div class="flex flex-col sm:flex-row gap-2">
            <input type="email" name="test_email" required placeholder="recipient@example.com"
                   class="flex-1 px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <button type="submit" class="px-4 py-2 rounded-md bg-[#171717] hover:bg-[#333333] text-white font-medium transition cursor-pointer">
                Send Test Email
            </button>
        </div>
    </form>
</div>
@endsection
