@extends('school.layouts.app')

@section('title', 'Send Message — School Panel')
@section('page_title', 'Send Message')

@section('content')
<div class="space-y-6">
    <!-- Header & SMS Status -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Send Message</h1>
            <p class="text-xs text-[#707070] mt-1">Filter parents by class or student group and send bulk SMS in the background.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($isSmsConfigured)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    SMS API Configured
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-[#fafafa] text-[#171717] border border-[#dfdfdf]">
                    Balance: <strong id="smsBalanceText">Loading...</strong>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    SMS API Not Configured
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('school.messages.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-center gap-3 text-xs">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search parent name, phone or student..."
                   class="w-full px-3 py-2 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
        </div>
        <select name="class_id" onchange="this.form.submit()"
                class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <option value="">All Classes</option>
            @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>
                    {{ $cls->name }}{{ $cls->section ? ' (' . $cls->section . ')' : '' }}
                </option>
            @endforeach
        </select>

        <select name="group_id" onchange="this.form.submit()"
                class="px-3 py-2 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <option value="">All Student Groups</option>
            @foreach($groups as $grp)
                <option value="{{ $grp->id }}" {{ ($groupId ?? '') == $grp->id ? 'selected' : '' }}>
                    {{ $grp->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
            Search
        </button>

        @if(!empty($classId) || !empty($groupId) || !empty($search))
            <a href="{{ route('school.messages.index') }}" class="px-3 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition">
                Reset Filters
            </a>
        @endif
    </form>

    <!-- Bulk SMS Form -->
    <form method="POST" action="{{ route('school.messages.send') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        <!-- Parents List with Checkboxes -->
        <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-[#ededed] bg-[#fafafa] flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 font-medium text-[#171717] cursor-pointer">
                    <input type="checkbox" id="selectAllParents" class="rounded border-[#dfdfdf] text-emerald-600 focus:ring-emerald-500">
                    <span>Select All Parents ({{ $parents->count() }})</span>
                </label>
                <span id="selectedCountText" class="text-[#707070]">0 selected</span>
            </div>

            <div class="max-h-[420px] overflow-y-auto divide-y divide-[#ededed] text-xs">
                @forelse($parents as $parent)
                    <label class="flex items-center justify-between px-4 py-3 hover:bg-[#fafafa] cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="parent_ids[]" value="{{ $parent->id }}"
                                   class="parent-checkbox rounded border-[#dfdfdf] text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <p class="font-medium text-[#171717]">{{ $parent->name }}</p>
                                <p class="text-[11px] text-[#707070]">
                                    Students: {{ $parent->students->pluck('name')->implode(', ') ?: 'None' }}
                                </p>
                            </div>
                        </div>
                        <span class="font-mono text-[#171717]">{{ $parent->phone ?: 'No Phone' }}</span>
                    </label>
                @empty
                    <div class="py-10 text-center text-xs text-[#707070]">
                        No parents found matching the selected filters.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Message Composer -->
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4 text-xs self-start">
            <h2 class="text-sm font-semibold text-[#171717]">Compose SMS</h2>
            <div>
                <label class="block font-medium text-[#171717] mb-1.5">Message <span class="text-red-500">*</span></label>
                <textarea name="message" rows="6" required maxlength="1000" placeholder="Write your SMS message here..."
                          class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500"></textarea>
            </div>

            <button type="submit"
                    {{ $isSmsConfigured ? '' : 'disabled' }}
                    class="w-full py-2.5 px-4 rounded-md font-medium text-white transition inline-flex items-center justify-center gap-2 {{ $isSmsConfigured ? 'bg-emerald-600 hover:bg-emerald-700 cursor-pointer' : 'bg-gray-300 cursor-not-allowed' }}">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Send Bulk SMS</span>
            </button>
            @unless($isSmsConfigured)
                <p class="text-[11px] text-red-600 text-center">SMS API must be configured before sending messages.</p>
            @endunless
        </div>
    </form>
</div>

<script>
    const selectAll = document.getElementById('selectAllParents');
    const checkboxes = document.querySelectorAll('.parent-checkbox');
    const countText = document.getElementById('selectedCountText');

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.parent-checkbox:checked').length;
        countText.textContent = checked + ' selected';
    }

    selectAll?.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateSelectedCount();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelectedCount));

    @if($isSmsConfigured)
    fetch('{{ route('school.messages.balance') }}')
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('smsBalanceText');
            if (el) el.textContent = data.balance ?? 'N/A';
        })
        .catch(() => {
            const el = document.getElementById('smsBalanceText');
            if (el) el.textContent = 'N/A';
        });
    @endif
</script>
@endsection
