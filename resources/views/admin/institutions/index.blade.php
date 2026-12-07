@extends('admin.layouts.app')

@section('title', 'Institutions')
@section('breadcrumb', 'Institutions')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Institutions</h1>
        <p class="text-sm text-[#707070] mt-0.5">View and manage all registered institutions and their owners.</p>
      </div>
      <div class="flex items-center gap-2 self-start sm:self-auto">
        <a href="{{ route('admin.institutions.export') }}" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="download" class="w-4 h-4 text-[#24b47e]"></i>
          Export
        </a>
        <button type="button" onclick="openInstModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
          <i data-lucide="plus" class="w-4 h-4"></i>
          Add Institution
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

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
            <tr>
              <th class="px-5 py-3 font-medium">Institution</th>
              <th class="px-5 py-3 font-medium">Category &amp; Plan</th>
              <th class="px-5 py-3 font-medium">Owner / Admin</th>
              <th class="px-5 py-3 font-medium">Contact &amp; Address</th>
              <th class="px-5 py-3 font-medium">Status</th>
              <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-xs">
            @forelse ($institutions as $inst)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-5 py-3.5 align-top">
                  <div class="flex items-center gap-3">
                    @if ($inst->logo)
                      <img src="{{ asset($inst->logo) }}" alt="{{ $inst->name }}" class="w-9 h-9 rounded-md object-contain border border-[#dfdfdf] p-0.5 bg-white shrink-0" />
                    @else
                      <div class="w-9 h-9 rounded-md bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center shrink-0">
                        <i data-lucide="building-2" class="w-4 h-4 text-[#707070]"></i>
                      </div>
                    @endif
                    <div>
                      <p class="font-medium text-[#171717]">{{ $inst->name }}</p>
                      <p class="font-mono-code text-[11px] text-[#707070]">{{ $inst->slug }}</p>
                      @if ($inst->eiin)
                        <p class="text-[11px] text-[#9a9a9a]">EIIN: {{ $inst->eiin }}</p>
                      @endif
                    </div>
                  </div>
                </td>
                <td class="px-5 py-3.5 align-top space-y-1.5">
                  <div>
                    <span class="px-2 py-0.5 rounded bg-[#fafafa] border border-[#dfdfdf] text-[#171717] font-medium inline-block">
                      {{ $inst->category?->name ?? 'N/A' }}
                    </span>
                  </div>
                  <div>
                    @php
                      $activeSub = \App\Models\Subscription::with('plan')
                          ->where('user_id', $inst->user_id)
                          ->where('status', 'active')
                          ->latest()
                          ->first();
                      $displayPlanName = $activeSub?->plan?->name ?? $inst->plan?->name;
                      $displayRange = $activeSub?->student_range ?? $inst->student_range;
                    @endphp
                    @if ($displayPlanName)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">
                      {{ $displayPlanName }}
                    </span>
                    @if ($displayRange)
                      <p class="text-[11px] text-[#707070] mt-0.5">{{ $displayRange }}</p>
                    @endif
                  @else
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#ff2201]/10 text-[#ff2201] font-medium">
                      No Plan
                    </span>
                  @endif
                  </div>
                </td>
                <td class="px-5 py-3.5 align-top">
                  <div class="flex items-center gap-2.5">
                    @if ($inst->user?->photo)
                      <img src="{{ asset($inst->user->photo) }}" alt="{{ $inst->user->name }}" class="w-8 h-8 rounded-full object-cover border border-[#dfdfdf] shrink-0" />
                    @else
                      <div class="w-8 h-8 rounded-full bg-[#fafafa] border border-[#dfdfdf] flex items-center justify-center shrink-0">
                        <i data-lucide="user" class="w-4 h-4 text-[#707070]"></i>
                      </div>
                    @endif
                    <div class="space-y-0.5">
                      <p class="font-medium text-[#171717]">{{ $inst->user?->name ?? 'N/A' }}</p>
                      <p class="text-[#707070]">{{ $inst->user?->email ?? '' }}</p>
                      <p class="font-mono-code text-[#707070]">{{ $inst->user?->phone ?? '' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-5 py-3.5 align-top space-y-0.5 max-w-xs">
                  <p class="font-mono-code text-[#171717]">{{ $inst->phone }}</p>
                  <p class="text-[#707070]">{{ $inst->email }}</p>
                  <p class="text-[#9a9a9a] truncate">{{ $inst->address }}</p>
                </td>
                <td class="px-5 py-3.5 align-top">
                  <form method="POST" action="{{ route('admin.institutions.toggle', $inst) }}" class="inline-flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <button type="submit" role="switch" aria-checked="{{ $inst->status ? 'true' : 'false' }}" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out {{ $inst->status ? 'bg-[#3ecf8e]' : 'bg-[#dfdfdf]' }}">
                      <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition duration-200 ease-in-out {{ $inst->status ? 'translate-x-4' : 'translate-x-0' }}"></span>
                    </button>
                  </form>
                </td>
                <td class="px-5 py-3.5 align-top text-right space-x-1.5 whitespace-nowrap">
                  <button type="button" onclick='openInstModal(@json($inst))' class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] inline-flex items-center gap-1">
                    <i data-lucide="pencil" class="w-3 h-3 text-[#707070]"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.institutions.destroy', $inst) }}" class="inline" data-confirm="Are you sure you want to delete '{{ $inst->name }}'?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] inline-flex items-center">
                      <i data-lucide="trash-2" class="w-3 h-3"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-[#707070]">No institutions found. Click <strong>Add Institution</strong> to create one.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($institutions->hasPages())
        <div class="px-5 py-3 border-t border-[#ededed]">
          {{ $institutions->links() }}
        </div>
      @endif
    </div>
  </div>

  <!-- Add / Edit Institution Modal -->
  <div id="instModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-2xl w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="instModalTitle" class="text-sm font-medium text-[#171717]">Add Institution</h3>
        <button type="button" onclick="closeInstModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="instForm" method="POST" action="{{ route('admin.institutions.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
        @csrf
        <input type="hidden" name="_method" id="instMethod" value="POST" />

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Institute Name *</label>
            <input type="text" name="name" id="instName" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Category *</label>
            <select name="institution_category_id" id="instCategory" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]">
              <option value="">Select category...</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">EIIN / Reg. No</label>
            <input type="text" name="eiin" id="instEiin" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Official Phone *</label>
            <input type="tel" name="phone" id="instPhone" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Official Email *</label>
            <input type="email" name="email" id="instEmail" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 items-center">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Full Address *</label>
            <textarea name="address" id="instAddress" rows="2" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]"></textarea>
          </div>
          <div class="flex items-center gap-3">
            <img id="instLogoPreview" src="" alt="Logo" class="hidden w-12 h-12 rounded object-contain border border-[#dfdfdf] p-1" />
            <div class="flex-1">
              <label class="block text-xs font-medium text-[#171717] mb-1.5">School Logo</label>
              <input type="file" name="logo" accept="image/*" data-preview="#instLogoPreview" class="block w-full text-xs text-[#707070] file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-[#fafafa] cursor-pointer" />
            </div>
          </div>
        </div>

        <div class="pt-3 border-t border-[#ededed] space-y-3">
          <p class="text-[11px] font-medium uppercase tracking-wider text-[#9a9a9a]">Owner / School Admin Details</p>
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#171717] mb-1.5">Admin Name *</label>
              <input type="text" name="admin_name" id="instAdminName" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#171717] mb-1.5">Admin Phone *</label>
              <input type="tel" name="admin_phone" id="instAdminPhone" maxlength="11" minlength="11" pattern="01[3-9][0-9]{8}" inputmode="numeric" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
            </div>
          </div>
          <div id="instAuthFields" class="grid sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#171717] mb-1.5">Admin Email *</label>
              <input type="email" name="admin_email" id="instAdminEmail" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#171717] mb-1.5">Password *</label>
              <input type="password" name="password" id="instAdminPassword" minlength="8" required class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e]" />
            </div>
          </div>
        </div>

        <div class="flex items-center justify-between pt-2">
          <span class="text-xs font-medium text-[#171717]">Active Status</span>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="status" id="instStatus" value="1" checked class="sr-only peer" />
            <div class="w-9 h-5 bg-[#dfdfdf] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#3ecf8e]"></div>
          </label>
        </div>

        <div class="pt-3 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeInstModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save Institution</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const instStoreUrl = @json(route('admin.institutions.store'));
    const instUpdateBaseUrl = @json(url('/admin/institutions'));
    const assetBase = @json(asset(''));

    function openInstModal(inst = null) {
      const form = document.getElementById('instForm');
      const methodInput = document.getElementById('instMethod');
      const title = document.getElementById('instModalTitle');
      const authFields = document.getElementById('instAuthFields');
      const adminEmail = document.getElementById('instAdminEmail');
      const adminPass = document.getElementById('instAdminPassword');
      const logoPreview = document.getElementById('instLogoPreview');

      if (inst) {
        title.textContent = 'Edit Institution';
        form.action = `${instUpdateBaseUrl}/${inst.id}`;
        methodInput.value = 'PUT';
        document.getElementById('instName').value = inst.name || '';
        document.getElementById('instCategory').value = inst.institution_category_id || '';
        document.getElementById('instEiin').value = inst.eiin || '';
        document.getElementById('instPhone').value = inst.phone || '';
        document.getElementById('instEmail').value = inst.email || '';
        document.getElementById('instAddress').value = inst.address || '';
        document.getElementById('instAdminName').value = inst.user?.name || '';
        document.getElementById('instAdminPhone').value = inst.user?.phone || '';
        document.getElementById('instStatus').checked = !!inst.status;

        authFields.classList.add('hidden');
        adminEmail.required = false;
        adminPass.required = false;

        if (inst.logo) {
          logoPreview.src = assetBase + inst.logo;
          logoPreview.classList.remove('hidden');
        } else {
          logoPreview.classList.add('hidden');
        }
      } else {
        title.textContent = 'Add Institution';
        form.action = instStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        document.getElementById('instStatus').checked = true;
        authFields.classList.remove('hidden');
        adminEmail.required = true;
        adminPass.required = true;
        logoPreview.classList.add('hidden');
      }

      document.getElementById('instModal').classList.remove('hidden');
    }

    function closeInstModal() {
      document.getElementById('instModal').classList.add('hidden');
    }
  </script>
@endsection
