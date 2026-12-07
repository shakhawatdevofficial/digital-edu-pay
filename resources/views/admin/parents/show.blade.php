@extends('admin.layouts.app')

@section('title', $parent->name . ' — Parent Details')
@section('breadcrumb', 'Parent Details')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.parents.index') }}" class="p-2 rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#525252] transition" title="Back to Parents">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <div>
          <h1 class="text-2xl font-medium tracking-tight text-[#171717]">{{ $parent->name }}</h1>
          <p class="text-sm text-[#707070] mt-0.5">Parent profile and linked students.</p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      {{-- Parent Info --}}
      <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5">
        <div class="flex items-center gap-4">
          @if($parent->photo)
            <img src="{{ asset($parent->photo) }}" alt="{{ $parent->name }}" class="w-16 h-16 rounded-full object-cover border border-[#dfdfdf]">
          @else
            <div class="w-16 h-16 rounded-full bg-[#e6f7ef] text-[#15803d] flex items-center justify-center text-xl font-semibold border border-[#b7ebd0]">
              {{ strtoupper(substr($parent->name, 0, 1)) }}
            </div>
          @endif
          <div>
            <h2 class="text-lg font-semibold text-[#171717]">{{ $parent->name }}</h2>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#e6f7ef] text-[#15803d] mt-1">Parent</span>
          </div>
        </div>

        <div class="border-t border-[#ededed] pt-4 space-y-3 text-sm">
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Phone</span>
            <span class="font-medium text-[#171717] text-right">{{ $parent->phone ?? '—' }}</span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Email</span>
            <span class="font-medium text-[#171717] text-right">{{ $parent->email ?? '—' }}</span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-[#707070]">Joined</span>
            <span class="font-medium text-[#171717] text-right">{{ $parent->created_at?->format('d M Y') ?? '—' }}</span>
          </div>
        </div>
      </div>

      {{-- Linked Students --}}
      <div class="lg:col-span-2 bg-white border border-[#dfdfdf] rounded-lg p-6">
        <h3 class="text-base font-medium text-[#171717] mb-4">Linked Students ({{ $parent->students->count() }})</h3>
        @if($parent->students->isEmpty())
          <div class="text-sm text-[#707070] py-8 text-center border border-dashed border-[#dfdfdf] rounded-md">
            No students linked to this parent.
          </div>
        @else
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($parent->students as $student)
              <a href="{{ route('admin.students.show', $student) }}" class="flex items-center gap-3 p-3.5 rounded-md border border-[#ededed] hover:border-[#3ecf8e] hover:bg-[#fafafa] transition">
                @if($student->photo)
                  <img src="{{ asset($student->photo) }}" alt="{{ $student->name }}" class="w-11 h-11 rounded-full object-cover border border-[#dfdfdf]">
                @else
                  <div class="w-11 h-11 rounded-full bg-[#f3f4f6] text-[#374151] flex items-center justify-center text-sm font-semibold border border-[#e5e7eb]">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                  </div>
                @endif
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-medium text-[#171717] truncate">{{ $student->name }}</p>
                  <p class="text-xs text-[#707070] truncate">
                    Roll: {{ $student->roll_number }}
                    @if($student->schoolClass)
                      · {{ $student->schoolClass->name }}{{ $student->schoolClass->section ? ' (' . $student->schoolClass->section . ')' : '' }}
                    @endif
                  </p>
                  @if($student->school?->institution?->name)
                    <p class="text-xs text-[#707070] truncate">{{ $student->school->institution->name }}</p>
                  @endif
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-[#9ca3af] shrink-0"></i>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
