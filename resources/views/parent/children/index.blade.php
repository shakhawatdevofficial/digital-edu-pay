@extends('parent.layouts.app')

@section('title', 'My Children — Parent Panel')
@section('page_title', 'My Children')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-[#171717]">My Children</h1>
        <p class="text-xs text-[#707070] mt-1">View your linked children and their school details.</p>
    </div>

    @if($children->isEmpty())
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-8 text-center text-xs text-[#707070]">
            No students are linked to your account yet.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($children as $child)
                <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        @if($child->photo)
                            <img src="{{ asset($child->photo) }}" alt="{{ $child->name }}"
                                 class="w-12 h-12 rounded-full object-cover border border-[#dfdfdf] shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-base shrink-0">
                                {{ strtoupper(substr($child->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="text-sm font-semibold text-[#171717]">{{ $child->name }}</h2>
                            <p class="text-[11px] text-[#707070]">{{ $child->school?->institution?->name ?? $child->school?->name ?? 'School' }}</p>
                        </div>
                    </div>

                    <div class="border-t border-[#ededed] pt-3 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-[#707070]">Roll Number</span>
                            <span class="font-mono font-medium text-[#171717]">{{ $child->roll_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#707070]">Class</span>
                            <span class="font-medium text-[#171717]">
                                {{ $child->schoolClass?->name ?? 'N/A' }}
                                {{ $child->schoolClass?->section ? '(' . $child->schoolClass->section . ')' : '' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#707070]">Student Group</span>
                            <span class="font-medium text-[#171717]">{{ $child->studentGroup?->name ?? 'Regular' }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#ededed]">
                        <a href="{{ route('parent.fees.index') }}"
                           class="w-full py-2 px-3 text-xs font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-center block transition">
                            View Student Fees
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
