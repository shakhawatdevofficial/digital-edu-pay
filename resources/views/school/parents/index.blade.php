@extends('school.layouts.app')

@section('title', 'Parents — Institute Panel')
@section('page_title', 'Parents')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Parents</h1>
            <p class="text-xs text-[#707070] mt-1">Manage parent accounts for your school.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('school.parents.export') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">
                <i data-lucide="download" class="w-4 h-4 text-emerald-600"></i>
                Export
            </a>
            <button type="button" onclick="openParentModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Parent
            </button>
        </div>
    </div>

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

    <!-- Search Bar -->
    <form method="GET" action="{{ route('school.parents.index') }}" class="flex flex-wrap items-center gap-2">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email or phone..."
                   class="w-full pl-3 pr-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
        </div>
        <button type="submit" class="px-3.5 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
            Search
        </button>
        @if(!empty($search))
            <a href="{{ route('school.parents.index') }}" class="px-3 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] transition">
                Clear
            </a>
        @endif
    </form>

    <!-- Parents Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Parent</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Phone Number</th>
                        <th class="py-3 px-4">Students</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($parents as $parent)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($parent->photo)
                                        <img src="{{ asset($parent->photo) }}" alt="{{ $parent->name }}" class="w-8 h-8 rounded-full object-cover border border-[#dfdfdf]">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-semibold text-xs">
                                            {{ strtoupper(substr($parent->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="font-medium text-[#171717]">{{ $parent->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-[#707070]">{{ $parent->email }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $parent->phone }}</td>
                            <td class="py-3 px-4">
                                @if($parent->students->isNotEmpty())
                                    <div class="flex -space-x-2 overflow-hidden">
                                        @foreach($parent->students as $st)
                                            @if($st->photo)
                                                <img src="{{ asset($st->photo) }}" alt="{{ $st->name }}" title="{{ $st->name }}"
                                                     class="inline-block h-7 w-7 rounded-full ring-2 ring-white object-cover bg-white">
                                            @else
                                                <span title="{{ $st->name }}"
                                                      class="inline-flex h-7 w-7 rounded-full ring-2 ring-white bg-emerald-100 text-emerald-700 items-center justify-center text-[10px] font-semibold">
                                                    {{ strtoupper(substr($st->name, 0, 1)) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-[#707070]">&mdash;</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('school.parents.show', $parent) }}"
                                   class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition">
                                    View
                                </a>
                                <button type="button"
                                        onclick='openParentModal(@json($parent))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('school.parents.destroy', $parent) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete {{ $parent->name }}?">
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
                            <td colspan="4" class="py-8 text-center text-xs text-[#707070]">
                                No parents found. Click "Add Parent" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($parents->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $parents->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Parent Modal -->
<div id="parentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-md overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="parentModalTitle" class="text-sm font-semibold text-[#171717]">Add Parent</h3>
            <button type="button" onclick="closeParentModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="parentForm" method="POST" action="{{ route('school.parents.store') }}" enctype="multipart/form-data" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="parentMethod" value="POST">

            <div>
                <label class="block font-medium text-[#171717] mb-1">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="parentName" required placeholder="Enter parent name"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="parentEmail" required placeholder="parent@example.com"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Phone Number <span class="text-red-500">*</span></label>
                <input type="text" name="phone" id="parentPhone" required placeholder="01XXXXXXXXX" maxlength="11" inputmode="numeric" pattern="[0-9]{1,11}" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">
                    Password <span id="parentPasswordRequired" class="text-red-500">*</span>
                    <span id="parentPasswordHint" class="hidden text-[10px] text-[#707070] font-normal">(Leave blank to keep current)</span>
                </label>
                <input type="password" name="password" id="parentPassword" required placeholder="Minimum 6 characters"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Photo <span class="text-[10px] text-[#707070] font-normal">(Optional)</span></label>
                <input type="file" name="photo" id="parentPhoto" accept="image/*"
                       class="w-full px-3 py-1.5 border border-[#dfdfdf] rounded-md text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeParentModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                    Save Parent
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openParentModal(parent = null) {
        const modal = document.getElementById('parentModal');
        const form = document.getElementById('parentForm');
        const title = document.getElementById('parentModalTitle');
        const methodInput = document.getElementById('parentMethod');
        const passwordInput = document.getElementById('parentPassword');
        const passwordReq = document.getElementById('parentPasswordRequired');
        const passwordHint = document.getElementById('parentPasswordHint');

        if (parent) {
            title.textContent = 'Edit Parent';
            form.action = '/school/parents/' + parent.id;
            methodInput.value = 'PUT';

            document.getElementById('parentName').value = parent.name || '';
            document.getElementById('parentEmail').value = parent.email || '';
            document.getElementById('parentPhone').value = parent.phone || '';
            passwordInput.value = '';
            passwordInput.required = false;
            passwordReq.classList.add('hidden');
            passwordHint.classList.remove('hidden');
        } else {
            title.textContent = 'Add Parent';
            form.action = '{{ route('school.parents.store') }}';
            methodInput.value = 'POST';
            form.reset();
            passwordInput.required = true;
            passwordReq.classList.remove('hidden');
            passwordHint.classList.add('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeParentModal() {
        const modal = document.getElementById('parentModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
