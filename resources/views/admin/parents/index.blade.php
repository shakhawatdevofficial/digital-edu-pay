@extends('admin.layouts.app')

@section('title', 'Parents')
@section('breadcrumb', 'Parents')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">All Parents</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage parent accounts and view their connected students.</p>
      </div>
      <div class="flex items-center gap-2 self-start sm:self-auto">
        <button type="button" onclick="openParentExportModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="download" class="w-4 h-4 text-[#24b47e]"></i>
          Export
        </button>
        <button type="button" onclick="openParentModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="plus" class="w-4 h-4"></i>
          Add Parent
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

    <!-- Search -->
    <form method="GET" action="{{ route('admin.parents.index') }}" class="bg-white border border-[#dfdfdf] rounded-lg p-4 flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[220px]">
        <label class="block text-xs font-medium text-[#707070] mb-1">Search Parent</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, Email, or Phone..." class="w-full px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md" />
      </div>
      <div class="flex items-center gap-2">
        <button type="submit" class="px-4 py-1.5 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Search</button>
        @if (request('search'))
          <a href="{{ route('admin.parents.index') }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#707070]">Reset</a>
        @endif
      </div>
    </form>

    <!-- Parents Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Parent</th>
              <th class="px-4 py-3 font-medium">Contact</th>
              <th class="px-4 py-3 font-medium">Connected Students</th>
              <th class="px-4 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($parents as $parent)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3">
                    @if ($parent->photo)
                      <img src="{{ asset($parent->photo) }}" alt="{{ $parent->name }}" class="w-9 h-9 rounded-full object-cover border border-[#dfdfdf] shrink-0" />
                    @else
                      <div class="w-9 h-9 rounded-full bg-[#005a2b] text-white font-semibold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($parent->name, 0, 1)) }}
                      </div>
                    @endif
                    <p class="font-medium text-[#171717] text-sm">{{ $parent->name }}</p>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <p class="text-[#171717]">{{ $parent->email }}</p>
                  <p class="text-[11px] text-[#707070]">{{ $parent->phone ?? 'N/A' }}</p>
                </td>
                <td class="px-4 py-3">
                  @if ($parent->students->isNotEmpty())
                    <div class="flex -space-x-2 overflow-hidden">
                      @foreach ($parent->students as $child)
                        @if ($child->photo)
                          <img
                            src="{{ asset($child->photo) }}"
                            alt="{{ $child->name }}"
                            title="{{ $child->name }} (Roll: {{ $child->roll_number }})"
                            class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover cursor-pointer"
                          />
                        @else
                          <div
                            title="{{ $child->name }} (Roll: {{ $child->roll_number }})"
                            class="inline-flex h-8 w-8 rounded-full ring-2 ring-white bg-[#3ecf8e]/20 text-[#005a2b] text-[11px] font-bold items-center justify-center cursor-pointer"
                          >
                            {{ strtoupper(substr($child->name, 0, 1)) }}
                          </div>
                        @endif
                      @endforeach
                    </div>
                  @else
                    <span class="text-[#9a9a9a]">No students connected</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-1.5">
                    <a
                      href="{{ route('admin.parents.show', $parent) }}"
                      class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]"
                      title="View Parent"
                    >
                      <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </a>
                    <button
                      type="button"
                      onclick='openParentModal(@json($parent))'
                      class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717]"
                      title="Edit Parent"
                    >
                      <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.parents.destroy', $parent) }}" data-confirm="Delete parent '{{ $parent->name }}'?" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-1.5 rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201]" title="Delete Parent">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-4 py-8 text-center text-[#707070]">No parents found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $parents->links() }}</div>
  </div>

  <!-- Add / Edit Parent Modal -->
  <div id="parentModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="parentModalTitle" class="text-sm font-medium text-[#171717]">Add Parent</h3>
        <button type="button" onclick="closeParentModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="parentForm" method="POST" action="{{ route('admin.parents.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="parentMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Full Name *</label>
            <input type="text" name="name" id="parentName" required placeholder="Parent name" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Phone</label>
            <input type="text" name="phone" id="parentPhone" placeholder="017XXXXXXXX" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Email *</label>
            <input type="email" name="email" id="parentEmail" required placeholder="parent@example.com" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Password <span id="parentPwdHint" class="text-[#707070] font-normal">*</span></label>
            <input type="password" name="password" id="parentPassword" placeholder="Min 6 characters" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-[#ededed]">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Filter by Institution</label>
            <select id="parentFilterInst" class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
              <option value="">All Institutions</option>
              @foreach ($institutions as $inst)
                <option value="{{ $inst->id }}">{{ $inst->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Filter by Class &amp; Section</label>
            <select id="parentFilterClass" class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
              <option value="">All Classes</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Connect Students</label>
          <select name="student_ids[]" id="parentStudents" multiple class="w-full px-3 py-2 text-xs bg-white border border-[#dfdfdf] rounded-md">
          </select>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeParentModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717]">Save Parent</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const parentStoreUrl = @json(route('admin.parents.store'));
    const parentUpdateBaseUrl = @json(url('/admin/parents'));

    function openParentModal(parent = null) {
      const form = document.getElementById('parentForm');
      const methodInput = document.getElementById('parentMethod');
      const title = document.getElementById('parentModalTitle');
      const pwdInput = document.getElementById('parentPassword');
      const pwdHint = document.getElementById('parentPwdHint');
      const studentSelect = document.getElementById('parentStudents');

      $('#parentFilterInst').val('').trigger('change.select2');
      loadParentClasses('');
      $('#parentStudents').empty();

      if (parent) {
        title.textContent = 'Edit Parent';
        form.action = `${parentUpdateBaseUrl}/${parent.id}`;
        methodInput.value = 'PUT';
        document.getElementById('parentName').value = parent.name || '';
        document.getElementById('parentPhone').value = parent.phone || '';
        document.getElementById('parentEmail').value = parent.email || '';
        pwdInput.required = false;
        pwdInput.value = '';
        pwdHint.textContent = '(Optional)';

        (parent.students || []).forEach(s => {
          const opt = new Option(`${s.name} (Roll: ${s.roll_number})`, s.id, true, true);
          $('#parentStudents').append(opt);
        });
        $('#parentStudents').trigger('change');
      } else {
        title.textContent = 'Add Parent';
        form.action = parentStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        pwdInput.required = true;
        pwdHint.textContent = '*';
        $('#parentStudents').trigger('change');
      }

      document.getElementById('parentModal').classList.remove('hidden');
    }

    function closeParentModal() {
      document.getElementById('parentModal').classList.add('hidden');
    }
  </script>

  <!-- Export Parents Modal -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <div id="parentExportModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-md w-full shadow-xl overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 class="text-sm font-medium text-[#171717]">Export Parents (Excel / CSV)</h3>
        <button type="button" onclick="closeParentExportModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form method="GET" action="{{ route('admin.parents.export') }}" class="p-6 space-y-4">
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Institution</label>
          <select name="institution_id" id="exportParentInst" class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
            <option value="">All Institutions</option>
            @foreach ($institutions as $inst)
              <option value="{{ $inst->id }}">{{ $inst->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeParentExportModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] inline-flex items-center gap-1.5">
            <i data-lucide="download" class="w-4 h-4"></i>
            Download Excel
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
    const ajaxClassesUrl = @json(route('admin.ajax.classes'));
    const ajaxStudentsUrl = @json(route('admin.ajax.students'));

    async function loadParentClasses(instId) {
      const classSelect = document.getElementById('parentFilterClass');
      classSelect.innerHTML = '<option value="">All Classes</option>';
      if (!instId) return;

      try {
        const res = await fetch(`${ajaxClassesUrl}?institution_id=${encodeURIComponent(instId)}`);
        const classes = await res.json();
        classes.forEach(c => {
          const opt = document.createElement('option');
          opt.value = c.id;
          opt.textContent = c.name + (c.section ? ` (${c.section})` : '');
          classSelect.appendChild(opt);
        });
      } catch (err) {
        console.error(err);
      }
    }

    $(document).ready(function () {
      $('#exportParentInst').select2({
        dropdownParent: $('#parentExportModal'),
        width: '100%',
        placeholder: 'All Institutions',
        allowClear: true
      });
      $('#parentFilterInst').select2({
        dropdownParent: $('#parentModal'),
        width: '100%',
        placeholder: 'All Institutions',
        allowClear: true
      }).on('change', function () {
        loadParentClasses($(this).val() || '');
      });
      $('#parentStudents').select2({
        dropdownParent: $('#parentModal'),
        width: '100%',
        placeholder: 'Search student by name or roll...',
        ajax: {
          url: ajaxStudentsUrl,
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
              q: params.term || '',
              institution_id: $('#parentFilterInst').val() || '',
              school_class_id: $('#parentFilterClass').val() || ''
            };
          },
          processResults: function (data) {
            return { results: data.results || [] };
          }
        }
      });
    });

    function openParentExportModal() {
      document.getElementById('parentExportModal').classList.remove('hidden');
    }

    function closeParentExportModal() {
      document.getElementById('parentExportModal').classList.add('hidden');
    }
  </script>
@endsection
