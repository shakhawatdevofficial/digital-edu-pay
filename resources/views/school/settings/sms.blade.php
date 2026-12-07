@extends('school.layouts.app')

@section('title', 'SMS Settings — Institute Panel')
@section('page_title', 'SMS Settings')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">SMS Settings</h1>
        <p class="text-xs text-[#707070] mt-1">Configure your school's GenNet Push SMS API credentials.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('school.settings.sms.update') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-4 text-xs">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-semibold text-[#171717] pb-3 border-b border-[#ededed]">GenNet Push SMS API v3.0.0</h2>

        <div class="space-y-4">
            <div>
                <label class="block font-medium text-[#171717] mb-1">API Base URL</label>
                <input type="url" name="base_url" value="{{ old('base_url', $setting?->base_url ?? 'https://mobilesms.store') }}" required
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">API Token (api_token)</label>
                    <input type="text" name="api_token" value="{{ old('api_token', $setting?->api_token) }}" required placeholder="Enter GenNet API token"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Sender ID / Masking Name (sid)</label>
                    <input type="text" name="sid" value="{{ old('sid', $setting?->sid) }}" required placeholder="e.g. DigitalEdu"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-[#ededed] flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                Save SMS Settings
            </button>
        </div>
    </form>

    <!-- Test SMS -->
    <form method="POST" action="{{ route('school.settings.sms.test') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-3 text-xs">
        @csrf
        <h2 class="text-sm font-semibold text-[#171717]">Send Test SMS</h2>
        <div>
            <label class="block font-medium text-[#171717] mb-1">Recipient Phone Number</label>
            <input type="text" name="phone" required placeholder="017XXXXXXXX"
                   class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
        </div>
        <div>
            <label class="block font-medium text-[#171717] mb-1">Test Message</label>
            <textarea name="message" rows="2" required class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">Test SMS from Digital Edu Pay</textarea>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-md bg-[#171717] hover:bg-[#333333] text-white font-medium transition cursor-pointer">
                Send Test SMS
            </button>
        </div>
    </form>
</div>
@endsection
