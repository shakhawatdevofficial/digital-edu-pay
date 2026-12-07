@extends('admin.layouts.app')

@section('title', 'Students')
@section('breadcrumb', 'Students')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">All Students</h1>
        <p class="text-sm text-[#707070] mt-0.5">View students across all institutions along with their class, group, and linked parents.</p>
      </div>
      <div class="flex items-center gap-2 self-start sm:self-auto">
        <button type="button" onclick="openExportModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="download" class="w-4 h-4 text-[#24b47e]"></i>
          Export
        </button>
        <button type="button" onclick="openStudentModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="plus" class="w-4 h-4"></i>
          Add Student
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-[#ff2201]/10 border border-[#ff2201]/30 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-[#ff2201] shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.students.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-medium text-[#707070] mb-1">Search Student</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Roll Number..." class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="w-56">
        <label class="block text-xs font-medium text-[#707070] mb-1">Institution</label>
        <select name="institution_id" id="filterInstitution" onchange="this.form.submit()" class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="">All Institutions</option>
          @foreach ($institutions as $inst)
            <option value="{{ $inst->id }}" {{ (string) request('institution_id') === (string) $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex items-center gap-2">
        <button type="submit" class="px-4 py-1.5 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Filter</button>
        @if (request()->hasAny(['search', 'institution_id']))
          <a href="{{ route('admin.students.index') }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#707070]">Reset</a>
        @endif
      </div>
    </form>

    <!-- Students Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Student</th>
              <th class="px-4 py-3 font-medium">Institution</th>
              <th class="px-4 py-3 font-medium">Class &amp; Section</th>
              <th class="px-4 py-3 font-medium">Group</th>
              <th class="px-4 py-3 font-medium">Parents</th>
              <th class="px-4 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($students as $student)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    @if ($student->photo)
                      <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="w-9 h-9 rounded-full object-cover border border-[#dfdfdf] shrink-0" />
                    @else
                      <div class="w-9 h-9 rounded-full bg-[#3ecf8e]/15 text-[#24b47e] font-semibold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                      </div>
                    @endif
                    <div>
                      <p class="font-medium text-[#171717] text-sm">{{ $student->name }}</p>
                      <p class="text-[11px] text-[#707070]">Roll: {{ $student->roll_number }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $student->school?->institution?->name ?? ($student->school?->name ?? 'N/A') }}</p>
                </td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                    {{ $student->schoolClass?->name ?? '-' }} {{ $student->schoolClass?->section ? '(' . $student->schoolClass->section . ')' : '' }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  @if ($student->studentGroup)
                    <span class="px-2 py-0.5 rounded-full bg-[#3ecf8e]/15 text-[#24b47e] font-medium">
                      {{ $student->studentGroup->name }}
                    </span>
                  @else
                    <span class="text-[#9a9a9a]">Regular</span>
                  @endif
                </td>
                <td class="px-4 py-3">
                  @if ($student->parents->isNotEmpty())
                    <div class="flex items-center gap-3">
                      <div class="flex -space-x-2 overflow-hidden shrink-0">
                        @foreach ($student->parents as $parent)
                          @if ($parent->photo)
                            <img src="{{ asset($parent->photo) }}" alt="{{ $parent->name }}" title="{{ $parent->name }}" class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover" />
                          @else
                            <div title="{{ $parent->name }}" class="inline-flex h-8 w-8 rounded-full ring-2 ring-white bg-[#005a2b] text-white text-[11px] font-bold items-center justify-center">
                              {{ strtoupper(substr($parent->name, 0, 1)) }}
                            </div>
                          @endif
                        @endforeach
                      </div>
                      <div class="min-w-0">
                        @foreach ($student->parents as $parent)
                          <p class="text-xs font-medium text-[#171717] truncate">{{ $parent->name }} <span class="text-[#707070] font-normal">({{ $parent->phone ?? $parent->email }})</span></p>
                        @endforeach
                      </div>
                    </div>
                  @else
                    <span class="text-[#9a9a9a]">No parent linked</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-1.5">
                    <a
                      href="{{ route('admin.students.show', $student) }}"
                      class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]"
                      title="View Student"
                    >
                      <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </a>
                    <button
                      type="button"
                      onclick='openStudentModal(@json($student))'
                      class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]"
                      title="Edit Student"
                    >
                      <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" data-confirm="Delete student '{{ $student->name }}' and all related fee/parent records?" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201]" title="Delete Student">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-8 text-center text-[#707070]">No students found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $students->links() }}</div>
  </div>

  <!-- Add / Edit Student Modal -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <div id="studentModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="studentModalTitle" class="text-sm font-medium text-[#171717]">Add Student</h3>
        <button type="button" onclick="closeStudentModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="studentForm" method="POST" action="{{ route('admin.students.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="studentMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Institution *</label>
            <select name="institution_id" id="studentInst" required class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
              <option value="">Select Institution</option>
              @foreach ($institutions as $inst)
                <option value="{{ $inst->id }}">{{ $inst->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Class &amp; Section *</label>
            <select name="school_class_id" id="studentClass" required class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
              <option value="">Select Class</option>
              @foreach ($classes as $cls)
                <option value="{{ $cls->id }}">{{ $cls->name }} {{ $cls->section ? '(' . $cls->section . ')' : '' }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Student Name *</label>
            <input type="text" name="name" id="studentName" required placeholder="Enter student name" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Roll Number *</label>
            <input type="number" name="roll_number" id="studentRoll" required min="1" placeholder="e.g. 1" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Student Group (Optional)</label>
          <select name="student_group_id" id="studentGroup" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
            <option value="">Regular (No Group)</option>
            @foreach ($groups as $grp)
              <option value="{{ $grp->id }}">{{ $grp->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Link Parents</label>
          <select name="parent_ids[]" id="studentParents" multiple class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
            @foreach ($parents as $p)
              <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->phone ?? $p->email }})</option>
            @endforeach
          </select>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeStudentModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717]">Save Student</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
    const studentStoreUrl = @json(route('admin.students.store'));
    const studentUpdateBaseUrl = @json(url('/admin/students'));
    const allClasses = @json($classes);
    const allGroups = @json($groups);

    $(document).ready(function () {
      $('#filterInstitution').select2({
        width: '100%',
        placeholder: 'All Institutions',
        allowClear: true
      });
      $('#studentParents').select2({
        dropdownParent: $('#studentModal'),
        width: '100%',
        placeholder: 'Search and select parents...'
      });
    });

    function filterByInstitution(instId, selectedClassId = '', selectedGroupId = '') {
      const classSelect = document.getElementById('studentClass');
      const groupSelect = document.getElementById('studentGroup');

      classSelect.innerHTML = '<option value="">Select Class</option>';
      allClasses.filter(c => String(c.institution_id) === String(instId)).forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name + (c.section ? ` (${c.section})` : '');
        if (String(c.id) === String(selectedClassId)) opt.selected = true;
        classSelect.appendChild(opt);
      });

      groupSelect.innerHTML = '<option value="">Regular (No Group)</option>';
      allGroups.filter(g => String(g.institution_id) === String(instId)).forEach(g => {
        const opt = document.createElement('option');
        opt.value = g.id;
        opt.textContent = g.name;
        if (String(g.id) === String(selectedGroupId)) opt.selected = true;
        groupSelect.appendChild(opt);
      });
    }

    document.getElementById('studentInst').addEventListener('change', function () {
      filterByInstitution(this.value);
    });

    function openStudentModal(student = null) {
      const form = document.getElementById('studentForm');
      const methodInput = document.getElementById('studentMethod');
      const title = document.getElementById('studentModalTitle');

      if (student) {
        title.textContent = 'Edit Student';
        form.action = `${studentUpdateBaseUrl}/${student.id}`;
        methodInput.value = 'PUT';
        document.getElementById('studentInst').value = student.institution_id || '';
        filterByInstitution(student.institution_id, student.school_class_id, student.student_group_id);
        document.getElementById('studentName').value = student.name || '';
        document.getElementById('studentRoll').value = student.roll_number || '';

        const linkedIds = (student.parents || []).map(p => String(p.id));
        $('#studentParents').val(linkedIds).trigger('change');
      } else {
        title.textContent = 'Add Student';
        form.action = studentStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        filterByInstitution('');
        $('#studentParents').val([]).trigger('change');
      }

      document.getElementById('studentModal').classList.remove('hidden');
    }

    function closeStudentModal() {
      document.getElementById('studentModal').classList.add('hidden');
    }
  </script>

  <!-- Export Students Modal -->
  <div id="exportModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-md w-full shadow-xl overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 class="text-sm font-medium text-[#171717]">Export Students (Excel / CSV)</h3>
        <button type="button" onclick="closeExportModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form method="GET" action="{{ route('admin.students.export') }}" class="p-6 space-y-4">
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Institution</label>
          <select name="institution_id" id="exportInst" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Institutions</option>
            @foreach ($institutions as $inst)
              <option value="{{ $inst->id }}">{{ $inst->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Class &amp; Section</label>
          <select name="school_class_id" id="exportClass" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Classes</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Student Group</label>
          <select name="student_group_id" id="exportGroup" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Groups</option>
            <option value="regular">Regular (No Group)</option>
          </select>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeExportModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] inline-flex items-center gap-1.5">
            <i data-lucide="download" class="w-4 h-4"></i>
            Download Excel
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function filterExportByInstitution(instId) {
      const classSelect = document.getElementById('exportClass');
      const groupSelect = document.getElementById('exportGroup');

      classSelect.innerHTML = '<option value="">All Classes</option>';
      const filteredClasses = instId ? allClasses.filter(c => String(c.institution_id) === String(instId)) : allClasses;
      filteredClasses.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name + (c.section ? ` (${c.section})` : '');
        classSelect.appendChild(opt);
      });

      groupSelect.innerHTML = '<option value="">All Groups</option><option value="regular">Regular (No Group)</option>';
      const filteredGroups = instId ? allGroups.filter(g => String(g.institution_id) === String(instId)) : allGroups;
      filteredGroups.forEach(g => {
        const opt = document.createElement('option');
        opt.value = g.id;
        opt.textContent = g.name;
        groupSelect.appendChild(opt);
      });
    }

    document.getElementById('exportInst')?.addEventListener('change', function () {
      filterExportByInstitution(this.value);
    });

    function openExportModal() {
      filterExportByInstitution(document.getElementById('exportInst').value);
      document.getElementById('exportModal').classList.remove('hidden');
    }

    function closeExportModal() {
      document.getElementById('exportModal').classList.add('hidden');
    }
  </script>
@endsection
