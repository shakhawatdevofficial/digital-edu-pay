@extends('admin.layouts.app')

@section('title', $student->name . ' — Student Details')
@section('breadcrumb', 'Student Details')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.students.index') }}" class="p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#525252] transition" title="Back to Students">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <div>
          <h1 class="text-2xl font-medium tracking-tight text-[#171717]">{{ $student->name }}</h1>
          <p class="text-sm text-[#707070] mt-0.5">Student profile, linked parents, and complete fee history.</p>
        </div>
      </div>
    </div>

    {{-- Profile & Parents --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      {{-- Student Info --}}
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5">
        <div class="flex items-center gap-4">
          @if($student->photo)
            <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="w-16 h-16 rounded-full object-cover border border-[#dfdfdf]">
          @else
            <div class="w-16 h-16 rounded-full bg-[#e6f7ef] text-[#15803d] flex items-center justify-center text-xl font-semibold border border-[#b7ebd0]">
              {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
          @endif
          <div>
            <h2 class="text-lg font-semibold text-[#171717]">{{ $student->name }}</h2>
            <p class="text-xs text-[#707070]">Roll: <span class="font-medium text-[#171717]">{{ $student->roll_number }}</span></p>
          </div>
        </div>

        <div class="border-t border-[#ededed] pt-4 space-y-3 text-sm">
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Institution</span>
            <span class="font-medium text-[#171717] text-right">{{ $student->school?->institution?->name ?? $student->school?->name ?? '—' }}</span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Class & Section</span>
            <span class="font-medium text-[#171717] text-right">
              {{ $student->schoolClass ? $student->schoolClass->name . ($student->schoolClass->section ? ' (' . $student->schoolClass->section . ')' : '') : '—' }}
            </span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Group</span>
            <span class="font-medium text-[#171717] text-right">{{ $student->studentGroup?->name ?? 'Regular' }}</span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Joined</span>
            <span class="font-medium text-[#171717] text-right">{{ $student->created_at?->format('d M Y') ?? '—' }}</span>
          </div>
        </div>
      </div>

      {{-- Linked Parents --}}
      <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg p-6">
        <h3 class="text-base font-medium text-[#171717] mb-4">Linked Parents ({{ $student->parents->count() }})</h3>
        @if($student->parents->isEmpty())
          <div class="text-sm text-[#707070] py-8 text-center border border-dashed border-[#dfdfdf] rounded-md">
            No parents linked to this student.
          </div>
        @else
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($student->parents as $parent)
              <a href="{{ route('admin.parents.show', $parent) }}" class="flex items-center gap-3 p-3.5 rounded-md border border-[#ededed] hover:border-[#3ecf8e] hover:bg-[#fafafa] transition">
                @if($parent->photo)
                  <img src="{{ asset($parent->photo) }}" alt="{{ $parent->name }}" class="w-11 h-11 rounded-full object-cover border border-[#dfdfdf]">
                @else
                  <div class="w-11 h-11 rounded-full bg-[#f3f4f6] text-[#374151] flex items-center justify-center text-sm font-semibold border border-[#e5e7eb]">
                    {{ strtoupper(substr($parent->name, 0, 1)) }}
                  </div>
                @endif
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-medium text-[#171717] truncate">{{ $parent->name }}</p>
                  <p class="text-xs text-[#707070] truncate">{{ $parent->phone ?? 'No phone' }}</p>
                  @if($parent->email)
                    <p class="text-xs text-[#707070] truncate">{{ $parent->email }}</p>
                  @endif
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-[#9ca3af] shrink-0"></i>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    {{-- Fee Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070] uppercase tracking-wider">Total Invoices</p>
        <p class="text-2xl font-semibold text-[#171717] mt-1">{{ number_format($summary['total_invoices']) }}</p>
      </div>
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070] uppercase tracking-wider">Total Paid</p>
        <p class="text-2xl font-semibold text-[#15803d] mt-1">৳{{ number_format((float) $summary['total_paid'], 2) }}</p>
      </div>
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-5">
        <p class="text-xs font-medium text-[#707070] uppercase tracking-wider">Total Due</p>
        <p class="text-2xl font-semibold text-[#dc2626] mt-1">৳{{ number_format((float) $summary['total_due'], 2) }}</p>
      </div>
    </div>

    {{-- Fees History Table --}}
    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 class="text-base font-medium text-[#171717]">Fees History</h3>
        <span class="text-xs text-[#707070]">Showing {{ $fees->firstItem() ?? 0 }}–{{ $fees->lastItem() ?? 0 }} of {{ $fees->total() }}</span>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-semibold uppercase tracking-wider text-[#707070]">
              <th class="py-3 px-4">Invoice #</th>
              <th class="py-3 px-4">Month / Year</th>
              <th class="py-3 px-4">Class</th>
              <th class="py-3 px-4">Base Fee</th>
              <th class="py-3 px-4">Discount</th>
              <th class="py-3 px-4">Total</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Payment Info</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-sm">
            @forelse($fees as $fee)
              <tr class="hover:bg-[#fafafa] transition">
                <td class="py-3 px-4 font-mono text-xs text-[#171717]">{{ $fee->invoice_number ?? '—' }}</td>
                <td class="py-3 px-4 text-[#171717]">{{ $fee->month }} {{ $fee->year }}</td>
                <td class="py-3 px-4 text-[#525252]">{{ $fee->schoolClass?->name ?? '—' }}</td>
                <td class="py-3 px-4 text-[#525252]">৳{{ number_format((float) $fee->base_fee, 2) }}</td>
                <td class="py-3 px-4 text-[#525252]">৳{{ number_format((float) $fee->discount_amount, 2) }}</td>
                <td class="py-3 px-4 font-semibold text-[#171717]">৳{{ number_format((float) $fee->total_amount, 2) }}</td>
                <td class="py-3 px-4">
                  @if($fee->status === 'paid')
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#e6f7ef] text-[#15803d]">Paid</span>
                  @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#fef2f2] text-[#dc2626]">{{ ucfirst($fee->status ?? 'Unpaid') }}</span>
                  @endif
                </td>
                <td class="py-3 px-4 text-xs text-[#707070]">
                  @if($fee->status === 'paid')
                    <div>{{ strtoupper($fee->payment_method ?? 'Online') }} @if($fee->transaction_id) · <span class="font-mono">{{ $fee->transaction_id }}</span> @endif</div>
                    <div>{{ $fee->paid_at?->format('d M Y, h:i A') ?? '' }} @if($fee->paidByParent) by {{ $fee->paidByParent->name }} @endif</div>
                  @else
                    —
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="py-10 text-center text-sm text-[#707070]">No fee records found for this student.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($fees->hasPages())
        <div class="px-6 py-4 border-t border-[#ededed]">
          {{ $fees->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
