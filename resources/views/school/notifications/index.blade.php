@extends('school.layouts.app')

@section('title', 'Notifications — Institute Panel')
@section('page_title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-[#171717]">Notifications</h1>
            <p class="text-xs text-[#707070] mt-1">View and manage all school fee and system notifications.</p>
        </div>
        <div class="flex items-center gap-2">
            <form action="{{ route('school.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] cursor-pointer">
                    Mark All Read
                </button>
            </form>
            <form action="{{ route('school.notifications.delete-all') }}" method="POST" data-confirm="Delete all notifications?">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 text-xs font-medium rounded-md border border-red-200 bg-white hover:bg-red-50 text-red-600 cursor-pointer">
                    Delete All
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg divide-y divide-[#ededed]">
        @forelse($notifications as $notif)
            <div class="p-4 flex items-start justify-between gap-4 hover:bg-[#fafafa] {{ $notif->is_read ? 'opacity-70' : '' }}">
                <a href="{{ route('school.notifications.read', $notif) }}" class="flex-1 flex items-start gap-3">
                    <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $notif->is_read ? 'bg-[#dfdfdf]' : 'bg-emerald-500' }}"></span>
                    <div>
                        <p class="text-xs font-semibold text-[#171717]">{{ $notif->title }}</p>
                        <p class="text-xs text-[#707070] mt-0.5">{{ $notif->message }}</p>
                        <p class="text-[11px] text-[#9a9a9a] mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                </a>
                <form action="{{ route('school.notifications.destroy', $notif) }}" method="POST" data-confirm="Delete this notification?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded border border-red-200 text-red-600 hover:bg-red-50 cursor-pointer" title="Delete">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                </form>
            </div>
        @empty
            <div class="p-8 text-center text-xs text-[#707070]">No notifications found.</div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
