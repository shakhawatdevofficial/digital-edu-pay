@extends('admin.layouts.app')

@section('title', 'Institute SMS Configure — Admin Panel')
@section('page_title', 'Institute SMS Configure')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Institute SMS Configure</h1>
            <p class="text-xs text-[#707070] mt-1">Manage SMS API credentials for registered schools.</p>
        </div>
        <button type="button" onclick="openSmsModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] transition cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add SMS Config
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-[#3ecf8e]/10 border border-[#3ecf8e]/30 text-xs text-[#171717] flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#34b27b]"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">School / User</th>
                        <th class="py-3 px-4">Base URL</th>
                        <th class="py-3 px-4">API Token</th>
                        <th class="py-3 px-4">SID</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($smsSettings as $sms)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4">
                                <p class="font-medium text-[#171717]">{{ $sms->user?->name ?? 'N/A' }}</p>
                                <p class="text-[11px] text-[#707070]">{{ $sms->user?->email ?? '' }}</p>
                            </td>
                            <td class="py-3 px-4 font-mono text-[#707070]">{{ $sms->base_url }}</td>
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ \Illuminate\Support\Str::limit($sms->api_token, 20) }}</td>
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $sms->sid }}</td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.school-sms.toggle', $sms) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="relative inline-flex h-5 w-9 items-center rounded-full transition cursor-pointer {{ $sms->is_active ? 'bg-[#3ecf8e]' : 'bg-[#dfdfdf]' }}"
                                            title="Toggle Status">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition {{ $sms->is_active ? 'translate-x-4' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                        onclick='openSmsModal(@json($sms))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.school-sms.destroy', $sms) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete this SMS configuration?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-red-200 text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-[#707070]">
                                No school SMS configurations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($smsSettings->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $smsSettings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="smsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-md overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="smsModalTitle" class="text-sm font-semibold text-[#171717]">Add SMS Configuration</h3>
            <button type="button" onclick="closeSmsModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="smsForm" method="POST" action="{{ route('admin.school-sms.store') }}" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="smsMethod" value="POST">

            <div>
                <label class="block font-medium text-[#171717] mb-1">School / User <span class="text-red-500">*</span></label>
                <select name="user_id" id="smsUserId" required
                        class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                    <option value="">Select School</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}">
                            {{ $school->institution?->name ?? $school->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Base URL <span class="text-red-500">*</span></label>
                <input type="url" name="base_url" id="smsBaseUrl" required value="https://mobilesms.store"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">API Token <span class="text-red-500">*</span></label>
                <input type="text" name="api_token" id="smsApiToken" required placeholder="Enter API token"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">SID / Masking Name <span class="text-red-500">*</span></label>
                <input type="text" name="sid" id="smsSid" required placeholder="e.g. DigitalEdu"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" id="smsIsActive" value="1" checked
                       class="rounded border-[#dfdfdf] text-[#3ecf8e] focus:ring-[#3ecf8e]">
                <label for="smsIsActive" class="font-medium text-[#171717]">Active</label>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeSmsModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] font-medium transition cursor-pointer">
                    Save Config
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSmsModal(sms = null) {
        const modal = document.getElementById('smsModal');
        const form = document.getElementById('smsForm');
        const title = document.getElementById('smsModalTitle');
        const methodInput = document.getElementById('smsMethod');

        if (sms) {
            title.textContent = 'Edit SMS Configuration';
            form.action = '/admin/school-sms/' + sms.id;
            methodInput.value = 'PUT';

            document.getElementById('smsUserId').value = sms.user_id || '';
            document.getElementById('smsBaseUrl').value = sms.base_url || 'https://mobilesms.store';
            document.getElementById('smsApiToken').value = sms.api_token || '';
            document.getElementById('smsSid').value = sms.sid || '';
            document.getElementById('smsIsActive').checked = !!sms.is_active;
        } else {
            title.textContent = 'Add SMS Configuration';
            form.action = '{{ route('admin.school-sms.store') }}';
            methodInput.value = 'POST';
            form.reset();
            document.getElementById('smsBaseUrl').value = 'https://mobilesms.store';
            document.getElementById('smsIsActive').checked = true;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSmsModal() {
        const modal = document.getElementById('smsModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
