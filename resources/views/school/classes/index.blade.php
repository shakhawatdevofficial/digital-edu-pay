@extends('school.layouts.app')

@section('title', 'My Classes — School Panel')
@section('page_title', 'My Classes')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">My Classes</h1>
            <p class="text-xs text-[#707070] mt-1">Manage your school classes, sections, and per-student monthly fees.</p>
        </div>
        <button type="button" onclick="openClassModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-indigo-600 hover:bg-indigo-700 text-white transition cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Class
        </button>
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

    <!-- Classes Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Class Name</th>
                        <th class="py-3 px-4">Section</th>
                        <th class="py-3 px-4">Per Student Fee</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($classes as $class)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $class->name }}</td>
                            <td class="py-3 px-4 text-[#707070]">{{ $class->section ?: '—' }}</td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">&#2547;{{ number_format($class->monthly_fee, 0) }}</td>
                            <td class="py-3 px-4">
                                <form action="{{ route('school.classes.toggle', $class) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="relative inline-flex h-5 w-9 items-center rounded-full transition cursor-pointer {{ $class->status ? 'bg-indigo-600' : 'bg-[#dfdfdf]' }}"
                                            title="Toggle Status">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition {{ $class->status ? 'translate-x-4' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                        onclick='openClassModal(@json($class))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('school.classes.destroy', $class) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete {{ $class->name }}?')">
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
                            <td colspan="5" class="py-8 text-center text-xs text-[#707070]">
                                No classes found. Click "Add Class" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($classes->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $classes->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Class Modal -->
<div id="classModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-md overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="classModalTitle" class="text-sm font-semibold text-[#171717]">Add Class</h3>
            <button type="button" onclick="closeClassModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="classForm" method="POST" action="{{ route('school.classes.store') }}" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="classMethod" value="POST">

            <div>
                <label class="block font-medium text-[#171717] mb-1">Class Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="className" required placeholder="e.g. Class 10"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Section</label>
                <input type="text" name="section" id="classSection" placeholder="e.g. A, Science"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Per Student Monthly Fee (&#2547;) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0" name="monthly_fee" id="classFee" required placeholder="e.g. 1500"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="status" id="classStatus" value="1" checked
                       class="rounded border-[#dfdfdf] text-indigo-600 focus:ring-indigo-500">
                <label for="classStatus" class="font-medium text-[#171717]">Active</label>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeClassModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition cursor-pointer">
                    Save Class
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openClassModal(cls = null) {
        const modal = document.getElementById('classModal');
        const form = document.getElementById('classForm');
        const title = document.getElementById('classModalTitle');
        const methodInput = document.getElementById('classMethod');

        if (cls) {
            title.textContent = 'Edit Class';
            form.action = '/school/my-classes/' + cls.id;
            methodInput.value = 'PUT';

            document.getElementById('className').value = cls.name || '';
            document.getElementById('classSection').value = cls.section || '';
            document.getElementById('classFee').value = cls.monthly_fee || 0;
            document.getElementById('classStatus').checked = !!cls.status;
        } else {
            title.textContent = 'Add Class';
            form.action = '{{ route('school.classes.store') }}';
            methodInput.value = 'POST';
            form.reset();
            document.getElementById('classStatus').checked = true;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeClassModal() {
        const modal = document.getElementById('classModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
