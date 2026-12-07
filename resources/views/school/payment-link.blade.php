@extends('school.layouts.app')

@section('title', 'Payment Link — Institute Panel')
@section('page_title', 'Payment Link')

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">Public Payment Link</h1>
        <p class="text-xs text-[#707070] mt-1">Share this link with parents or relatives to collect student tuition fees online.</p>
    </div>

    @if($institution)
        @php $payUrl = route('public.pay.show', $institution->slug); @endphp
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5 text-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#ededed] pb-4">
                <div>
                    <p class="text-sm font-semibold text-[#171717]">{{ $institution->name }}</p>
                    <p class="text-[#707070] mt-0.5">Anyone with this link can search a student by Class &amp; Roll Number and pay due fees.</p>
                </div>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=96x96&data={{ urlencode($payUrl) }}"
                     alt="Payment QR" class="w-24 h-24 border border-[#ededed] rounded p-1 bg-white shrink-0">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1.5">Your Institute Payment URL</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" readonly value="{{ $payUrl }}" id="pubPayUrlInput"
                           class="flex-1 px-3 py-2 bg-[#fafafa] border border-[#dfdfdf] rounded-md font-mono text-[#171717]">
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $payUrl }}'); this.textContent='Copied!';"
                            class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium cursor-pointer shrink-0">
                        Copy Link
                    </button>
                    <a href="{{ $payUrl }}" target="_blank"
                       class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] font-medium text-center shrink-0">
                        Open Page
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 text-xs text-[#707070]">
            No institution record found for your account.
        </div>
    @endif
</div>
@endsection
