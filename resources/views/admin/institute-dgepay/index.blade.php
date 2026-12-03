@extends('admin.layouts.app')

@section('title', 'Institute DGEPay Configure — Admin Panel')
@section('page_title', 'Institute DGEPay Configure')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Institute DGEPay Configure</h1>
            <p class="text-xs text-[#707070] mt-1">Manage DGEPay API credentials for registered institutes.</p>
        </div>
        <button type="button" onclick="openDgpModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#34b27b] text-[#171717] transition cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add DGEPay Config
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
                        <th class="py-3 px-4">Institute / User</th>
                        <th class="py-3 px-4">Base URL</th>
                        <th class="py-3 px-4">Client ID</th>
                        <th class="py-3 px-4">Secret Key</th>
                        <th class="py-3 px-4">API Key</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($dgepaySettings as $dgp)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4">
                                <p class="font-medium text-[#171717]">{{ $dgp->user?->institution?->name ?? $dgp->user?->name ?? 'N/A' }}</p>
                                <p class="text-[11px] text-[#707070]">{{ $dgp->user?->email ?? '' }}</p>
                            </td>
                            <td class="py-3 px-4 font-mono text-[#707070]">{{ $dgp->base_url }}</td>
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ \Illuminate\Support\Str::limit($dgp->client_id, 18) }}</td>
                            <td class="py-3 px-4 font-mono text-[#707070]">{{ \Illuminate\Support\Str::limit($dgp->client_secret_key, 14) }}</td>
                            <td class="py-3 px-4 font-mono text-[#707070]">{{ \Illuminate\Support\Str::limit($dgp->client_api_key, 14) }}</td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                        onclick='openDgpModal(@json($dgp))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.institute-dgepay.destroy', $dgp) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete this DGEPay configuration?">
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
                                No institute DGEPay configurations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($dgepaySettings->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $dgepaySettings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="dgpModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-md overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="dgpModalTitle" class="text-sm font-semibold text-[#171717]">Add DGEPay Configuration</h3>
            <button type="button" onclick="closeDgpModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="dgpForm" method="POST" action="{{ route('admin.institute-dgepay.store') }}" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="dgpMethod" value="POST">

            <div>
                <label class="block font-medium text-[#171717] mb-1">Institute <span class="text-red-500">*</span></label>
                <select name="user_id" id="dgpUserId" required
                        class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
                    <option value="">Select Institute</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->institution?->name ?? $school->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Base URL <span class="text-red-500">*</span></label>
                <input type="url" name="base_url" id="dgpBaseUrl" required value="https://api-uat.dgepay.net/dipon/v3"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Client ID <span class="text-red-500">*</span></label>
                <input type="text" name="client_id" id="dgpClientId" required placeholder="Enter Client ID"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Client Secret Key <span class="text-red-500">*</span></label>
                <input type="text" name="client_secret_key" id="dgpSecretKey" required placeholder="Enter Client Secret Key"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Client API Key <span class="text-red-500">*</span></label>
                <input type="text" name="client_api_key" id="dgpApiKey" required placeholder="Enter Client API Key"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-[#3ecf8e]">
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeDgpModal()"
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
    function openDgpModal(dgp = null) {
        const modal = document.getElementById('dgpModal');
        const form = document.getElementById('dgpForm');
        const title = document.getElementById('dgpModalTitle');
        const methodInput = document.getElementById('dgpMethod');

        if (dgp) {
            title.textContent = 'Edit DGEPay Configuration';
            form.action = '/admin/institute-dgepay/' + dgp.id;
            methodInput.value = 'PUT';

            document.getElementById('dgpUserId').value = dgp.user_id || '';
            document.getElementById('dgpBaseUrl').value = dgp.base_url || 'https://api-uat.dgepay.net/dipon/v3';
            document.getElementById('dgpClientId').value = dgp.client_id || '';
            document.getElementById('dgpSecretKey').value = dgp.client_secret_key || '';
            document.getElementById('dgpApiKey').value = dgp.client_api_key || '';
        } else {
            title.textContent = 'Add DGEPay Configuration';
            form.action = '{{ route('admin.institute-dgepay.store') }}';
            methodInput.value = 'POST';
            form.reset();
            document.getElementById('dgpBaseUrl').value = 'https://api-uat.dgepay.net/dipon/v3';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDgpModal() {
        const modal = document.getElementById('dgpModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
