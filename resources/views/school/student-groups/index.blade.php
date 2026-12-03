@extends('school.layouts.app')

@section('title', 'Student Group — School Panel')
@section('page_title', 'Student Group')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Student Group</h1>
            <p class="text-xs text-[#707070] mt-1">Manage student groups and their fee discounts (Flat or Percentage).</p>
        </div>
        <button type="button" onclick="openGroupModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium rounded-md bg-indigo-600 hover:bg-indigo-700 text-white transition cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add Group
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

    <!-- Groups Table -->
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium text-[#707070] uppercase tracking-wider">
                        <th class="py-3 px-4">Group Name</th>
                        <th class="py-3 px-4">Discount Type</th>
                        <th class="py-3 px-4">Discount Amount</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ededed] text-xs">
                    @forelse($groups as $group)
                        <tr class="hover:bg-[#fafafa] transition">
                            <td class="py-3 px-4 font-medium text-[#171717]">{{ $group->name }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[11px] font-medium">
                                    {{ ucfirst($group->discount_type) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#171717]">
                                @if($group->discount_type === 'percentage')
                                    {{ number_format($group->discount_amount, 0) }}%
                                @else
                                    &#2547;{{ number_format($group->discount_amount, 0) }}
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <button type="button"
                                        onclick='openGroupModal(@json($group))'
                                        class="inline-flex items-center px-2 py-1 text-[11px] font-medium rounded border border-[#dfdfdf] text-[#171717] hover:bg-[#fafafa] transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('school.student-groups.destroy', $group) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete {{ $group->name }}?')">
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
                                No student groups found. Click "Add Group" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($groups->hasPages())
            <div class="px-4 py-3 border-t border-[#ededed]">
                {{ $groups->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add/Edit Group Modal -->
<div id="groupModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 !mt-0">
    <div class="bg-white border border-[#dfdfdf] rounded-lg w-full max-w-md overflow-hidden shadow-lg">
        <div class="px-5 py-4 border-b border-[#ededed] flex items-center justify-between">
            <h3 id="groupModalTitle" class="text-sm font-semibold text-[#171717]">Add Student Group</h3>
            <button type="button" onclick="closeGroupModal()" class="text-[#707070] hover:text-[#171717] cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="groupForm" method="POST" action="{{ route('school.student-groups.store') }}" class="p-5 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="groupMethod" value="POST">

            <div>
                <label class="block font-medium text-[#171717] mb-1">Group Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="groupName" required placeholder="e.g. Scholarship, Sibling"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Discount Type <span class="text-red-500">*</span></label>
                <select name="discount_type" id="groupDiscountType" required
                        class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
                    <option value="flat">Flat (&#2547;)</option>
                    <option value="percentage">Percentage (%)</option>
                </select>
            </div>

            <div>
                <label class="block font-medium text-[#171717] mb-1">Discount Amount <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0" name="discount_amount" id="groupDiscountAmount" required placeholder="e.g. 500 or 20"
                       class="w-full px-3 py-2 border border-[#dfdfdf] rounded-md focus:outline-none focus:border-indigo-500">
            </div>

            <div class="pt-3 border-t border-[#ededed] flex justify-end gap-2">
                <button type="button" onclick="closeGroupModal()"
                        class="px-4 py-2 rounded-md border border-[#dfdfdf] text-[#707070] hover:bg-[#fafafa] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition cursor-pointer">
                    Save Group
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openGroupModal(group = null) {
        const modal = document.getElementById('groupModal');
        const form = document.getElementById('groupForm');
        const title = document.getElementById('groupModalTitle');
        const methodInput = document.getElementById('groupMethod');

        if (group) {
            title.textContent = 'Edit Student Group';
            form.action = '/school/student-groups/' + group.id;
            methodInput.value = 'PUT';

            document.getElementById('groupName').value = group.name || '';
            document.getElementById('groupDiscountType').value = group.discount_type || 'flat';
            document.getElementById('groupDiscountAmount').value = group.discount_amount || 0;
        } else {
            title.textContent = 'Add Student Group';
            form.action = '{{ route('school.student-groups.store') }}';
            methodInput.value = 'POST';
            form.reset();
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeGroupModal() {
        const modal = document.getElementById('groupModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
