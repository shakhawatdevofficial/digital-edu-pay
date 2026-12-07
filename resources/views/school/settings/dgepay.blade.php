@extends('school.layouts.app')

@section('title', 'DGEPay Settings — Institute Panel')
@section('page_title', 'DGEPay Settings')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">DGEPay Settings</h1>
        <p class="text-xs text-[#707070] mt-1">Configure your school's DGEPay API credentials.</p>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('school.settings.dgepay.update') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-4 text-xs">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-semibold text-[#171717] pb-3 border-b border-[#ededed]">DGEPay API Credentials</h2>

        <div class="space-y-4">
            <div>
                <label class="block font-medium text-[#171717] mb-1">API Base URL</label>
                <input type="url" name="base_url" value="{{ old('base_url', $setting?->base_url) }}" required placeholder="https://api-uat.dgepay.net/dipon/v3"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block font-medium text-[#171717] mb-1">Client ID</label>
                <input type="text" name="client_id" value="{{ old('client_id', $setting?->client_id) }}" required placeholder="Enter Client ID"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Client Secret Key</label>
                    <input type="text" name="client_secret_key" value="{{ old('client_secret_key', $setting?->client_secret_key) }}" required placeholder="Enter Client Secret Key"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Client API Key</label>
                    <input type="text" name="client_api_key" value="{{ old('client_api_key', $setting?->client_api_key) }}" required placeholder="Enter Client API Key"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-[#ededed] flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                Save DGEPay Settings
            </button>
        </div>
    </form>
</div>
@endsection
