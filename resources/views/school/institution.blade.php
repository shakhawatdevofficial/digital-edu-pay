@extends('school.layouts.app')

@section('title', 'My Institution — Institute Panel')
@section('page_title', 'My Institution')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">My Institution</h1>
        <p class="text-xs text-[#707070] mt-1">View and update your institution registration details.</p>
    </div>

    @if($institution)
        <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div>
                <p class="font-semibold text-emerald-900">Public Payment Link</p>
                <p class="font-mono text-emerald-700 mt-0.5">{{ route('public.pay.show', $institution->slug) }}</p>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText('{{ route('public.pay.show', $institution->slug) }}'); this.textContent='Copied!';"
                    class="px-3 py-1.5 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-medium shrink-0 cursor-pointer">
                Copy Payment Link
            </button>
        </div>
    @endif

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($institution)
        <form method="POST" action="{{ route('school.institution.update') }}" enctype="multipart/form-data" class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5 text-xs">
            @csrf
            @method('PUT')

            <!-- Centered Logo Preview & Upload -->
            <div class="flex flex-col items-center justify-center pb-5 border-b border-[#ededed] space-y-3">
                @if($institution->logo)
                    <img id="institutionLogoPreview" src="{{ asset($institution->logo) }}" alt="{{ $institution->name }}"
                         class="w-20 h-20 rounded-lg object-contain border border-[#dfdfdf] p-1 bg-white">
                @else
                    <div id="institutionLogoPlaceholder" class="w-20 h-20 rounded-lg bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center">
                        <i data-lucide="building-2" class="w-8 h-8 text-[#707070]"></i>
                    </div>
                    <img id="institutionLogoPreview" src="" alt="{{ $institution->name }}"
                         class="hidden w-20 h-20 rounded-lg object-contain border border-[#dfdfdf] p-1 bg-white">
                @endif
                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-[#dfdfdf] bg-[#fafafa] hover:bg-[#ededed] text-[#171717] font-medium cursor-pointer transition">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                    <span>Change Logo</span>
                    <input type="file" name="logo" accept="image/*" class="hidden" onchange="previewInstitutionLogo(this)">
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Institution Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $institution->name) }}" required
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Category</label>
                    <select name="institution_category_id"
                            class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('institution_category_id', $institution->institution_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">EIIN Number</label>
                    <input type="text" name="eiin" value="{{ old('eiin', $institution->eiin) }}"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $institution->phone) }}"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-[#171717] mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $institution->email) }}"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-[#171717] mb-1">Address</label>
                    <textarea name="address" rows="3"
                              class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">{{ old('address', $institution->address) }}</textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end">
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                    Update Institution
                </button>
            </div>
        </form>
    @else
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 text-xs text-[#707070]">
            No institution record is linked to your account yet.
        </div>
    @endif
</div>

<script>
    function previewInstitutionLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('institutionLogoPreview');
                const placeholder = document.getElementById('institutionLogoPlaceholder');
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
