@extends('school.layouts.app')

@section('title', 'Students — Institute Panel')
@section('page_title', 'Students')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #dfdfdf !important;
        border-radius: 0.375rem !important;
        min-height: 36px !important;
        font-size: 0.75rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
    }
    .select2-dropdown {
        border-color: #dfdfdf !important;
        font-size: 0.75rem !important;
        z-index: 9999 !important;
    }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Students</h1>
            <p class="text-xs text-[#707070] mt-1">Manage students, classes, groups, and linked parents.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="{{ route('school.students.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">
                <i data-lucide="download" class="w-4 h-4 text-emerald-600"></i>
                Export
            </a>
            <button type="button" onclick="openStudentModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Student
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

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('school.students.index') }}" class="flex flex-wrap items-center gap-2">
        <div class="relative flex-1 min-w-[200px] max-w-xs">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, roll, class or parent..."
                   class="w-full pl-3 pr-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
        </div>
        <select name="class_id" onchange="this.form.submit()"
                class="px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <option value="">All Classes</option>
            @foreach($classes as $cls)
                <option value="{{ $cls->id }}" {{ ($classId ?? '') == $cls->id ? 'selected' : '' }}>
                    {{ $cls->name }}{{ $cls->section ? ' (' . $cls->section . ')' : '' }}
                </option>
            @endforeach
        </select>
        <select name="group_id" onchange="this.form.submit()"
                class="px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
            <option value="">All Groups</option>
            @foreach($groups as $grp)
                <option value="{{ $grp->id }}" {{ ($groupId ?? '') == $grp->id ? 'selected' : '' }}>
                    {{ $grp->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-3.5 py-2 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
            Search
        </button>
        @if(!empty($search) || !empty($classId) || !empty($groupId))
            <a href="{{ route('school.students.index') }}" class="px-3 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] transition">
                Clear
            </a>
        @endif
    </form>

    <!-- Students Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Roll</th>
                        <th class="py-3 px-4">Class</th>
                        <th class="py-3 px-4">Group</th>
                        <th class="py-3 px-4">Parents</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($students as $student)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($student->photo)
                                        <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="w-8 h-8 rounded-full object-cover border border-[#dfdfdf]">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-semibold text-xs">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="font-medium text-[#171717]">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono text-[#171717]">{{ $student->roll_number }}</td>
                            <td class="py-3 px-4 text-[#707070]">
                                {{ $student->schoolClass?->name ?? 'N/A' }}
                                {{ $student->schoolClass?->section ? '(' . $student->schoolClass->section . ')' : '' }}
                            </td>
                            <td class="py-3 px-4 text-[#707070]">{{ $student->studentGroup?->name ?? '—' }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center -space-x-1.5">
                                    @forelse($student->parents as $p)
                                        @if($p->photo)
                                            <img src="{{ asset($p->photo) }}"
                                                 alt="{{ $p->name }}"
                                                 title="{{ $p->name }}"
                                                 class="w-7 h-7 rounded-full object-cover border-2 border-white ring-1 ring-[#dfdfdf] hover:z-10 hover:scale-110 transition cursor-pointer" />
                                        @else
                                            <span title="{{ $p->name }}"
                                                  class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-700 border-2 border-white ring-1 ring-emerald-200 flex items-center justify-center text-[11px] font-semibold hover:z-10 hover:scale-110 transition cursor-pointer">
                                                {{ mb_substr($p->name, 0, 1) }}
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-[#707070]">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('school.students.show', $student) }}"
                                   class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition">
                                    View
                                </a>
                                <button type="button"
                                        onclick='openStudentModal(@json($student))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('school.students.destroy', $student) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete {{ $student->name }}?">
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
                                No students found. Click "Add Student" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Student Modal -->
<div id="studentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-xl overflow-hidden shadow-lg my-8">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="studentModalTitle" class="text-sm font-semibold text-[#171717]">Add Student</h3>
            <button type="button" onclick="closeStudentModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="studentForm" method="POST" action="{{ route('school.students.store') }}" enctype="multipart/form-data" class="p-5 space-y-4 text-xs max-h-[80vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" id="studentMethod" value="POST">
            <input type="hidden" name="parent_mode" id="parentModeInput" value="existing">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-[#171717] mb-1">Student Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="studentName" required placeholder="Enter student name"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Roll Number <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="roll_number" id="studentRoll" required placeholder="e.g. 101"
                           class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Class <span class="text-red-500">*</span></label>
                    <select name="school_class_id" id="studentClass" required class="w-full select2-single">
                        <option value="">Select Class</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}">{{ $cls->name }}{{ $cls->section ? ' (' . $cls->section . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-[#171717] mb-1">Student Group</label>
                    <select name="student_group_id" id="studentGroup" class="w-full select2-single">
                        <option value="">None</option>
                        @foreach($groups as $grp)
                            <option value="{{ $grp->id }}">{{ $grp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-medium text-[#171717] mb-1">Photo <span class="text-[10px] text-[#707070] font-normal">(Optional)</span></label>
                    <input type="file" name="photo" id="studentPhoto" accept="image/*"
                           class="w-full px-3 py-1.5 border border-[#dfdfdf] rounded-md text-xs focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <!-- Parent Selection Section -->
            <div class="pt-3 border-t border-[#ededed] space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <label class="font-medium text-[#171717]">Does this student have an existing parent?</label>
                    <div class="inline-flex p-0.5 bg-[#ededed] rounded-md text-[11px] font-medium">
                        <button type="button" id="tabExistingParent" onclick="switchParentMode('existing')"
                                class="px-3 py-1 rounded bg-white text-[#171717] shadow-xs cursor-pointer">
                            Select Existing Parent
                        </button>
                        <button type="button" id="tabCreateParent" onclick="switchParentMode('create')"
                                class="px-3 py-1 rounded text-[#707070] hover:text-[#171717] cursor-pointer">
                            Create Parent
                        </button>
                    </div>
                </div>

                <!-- Existing Parent Select2 Multiple -->
                <div id="existingParentBox">
                    <label class="block font-medium text-[#707070] mb-1">Select Parents (Multiple)</label>
                    <select name="parent_ids[]" id="studentParents" multiple="multiple" class="w-full select2-multiple">
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }} ({{ $parent->phone ?: $parent->email }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Create New Parent Fields -->
                <div id="createParentBox" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-md bg-[#fafafa] border border-[#ededed]">
                    <div>
                        <label class="block font-medium text-[#171717] mb-1">Parent Name <span class="text-red-500">*</span></label>
                        <input type="text" name="new_parent_name" id="newParentName" placeholder="Parent name"
                               class="w-full px-3 py-1.5 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block font-medium text-[#171717] mb-1">Parent Email <span class="text-red-500">*</span></label>
                        <input type="email" name="new_parent_email" id="newParentEmail" placeholder="parent@example.com"
                               class="w-full px-3 py-1.5 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block font-medium text-[#171717] mb-1">Parent Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="new_parent_phone" id="newParentPhone" placeholder="01XXXXXXXXX" maxlength="11" inputmode="numeric" pattern="[0-9]{1,11}" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)"
                               class="w-full px-3 py-1.5 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block font-medium text-[#171717] mb-1">Parent Password <span class="text-red-500">*</span></label>
                        <input type="password" name="new_parent_password" id="newParentPassword" placeholder="Min 6 characters"
                               class="w-full px-3 py-1.5 bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-medium text-[#171717] mb-1">Parent Photo <span class="text-[10px] text-[#707070] font-normal">(Optional)</span></label>
                        <input type="file" name="new_parent_photo" accept="image/*"
                               class="w-full px-3 py-1.5 bg-white border border-[#dfdfdf] rounded-md text-xs">
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeStudentModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition cursor-pointer">
                    Save Student
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('.select2-single').select2({
            dropdownParent: $('#studentModal'),
            width: '100%'
        });
        $('.select2-multiple').select2({
            dropdownParent: $('#studentModal'),
            width: '100%',
            placeholder: 'Search and select parents...'
        });
    });

    function switchParentMode(mode) {
        document.getElementById('parentModeInput').value = mode;
        const existingBox = document.getElementById('existingParentBox');
        const createBox = document.getElementById('createParentBox');
        const tabExisting = document.getElementById('tabExistingParent');
        const tabCreate = document.getElementById('tabCreateParent');

        const reqFields = ['newParentName', 'newParentEmail', 'newParentPhone', 'newParentPassword'];

        if (mode === 'create') {
            existingBox.classList.add('hidden');
            createBox.classList.remove('hidden');
            tabCreate.className = 'px-3 py-1 rounded bg-white text-[#171717] shadow-xs cursor-pointer';
            tabExisting.className = 'px-3 py-1 rounded text-[#707070] hover:text-[#171717] cursor-pointer';
            reqFields.forEach(id => document.getElementById(id).required = true);
        } else {
            createBox.classList.add('hidden');
            existingBox.classList.remove('hidden');
            tabExisting.className = 'px-3 py-1 rounded bg-white text-[#171717] shadow-xs cursor-pointer';
            tabCreate.className = 'px-3 py-1 rounded text-[#707070] hover:text-[#171717] cursor-pointer';
            reqFields.forEach(id => document.getElementById(id).required = false);
        }
    }

    function openStudentModal(student = null) {
        const modal = document.getElementById('studentModal');
        const form = document.getElementById('studentForm');
        const title = document.getElementById('studentModalTitle');
        const methodInput = document.getElementById('studentMethod');

        switchParentMode('existing');

        if (student) {
            title.textContent = 'Edit Student';
            form.action = '/school/students/' + student.id;
            methodInput.value = 'PUT';

            document.getElementById('studentName').value = student.name || '';
            document.getElementById('studentRoll').value = student.roll_number || '';
            $('#studentClass').val(student.school_class_id || '').trigger('change');
            $('#studentGroup').val(student.student_group_id || '').trigger('change');

            const parentIds = (student.parents || []).map(p => String(p.id));
            $('#studentParents').val(parentIds).trigger('change');
        } else {
            title.textContent = 'Add Student';
            form.action = '{{ route('school.students.store') }}';
            methodInput.value = 'POST';
            form.reset();
            $('#studentClass').val('').trigger('change');
            $('#studentGroup').val('').trigger('change');
            $('#studentParents').val([]).trigger('change');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeStudentModal() {
        const modal = document.getElementById('studentModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
