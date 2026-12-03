@extends('admin.layouts.app')

@section('title', 'Notifications')
@section('breadcrumb', 'Notifications')

@section('content')
  <div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Notifications</h1>
        <p class="text-sm text-[#707070] mt-0.5">View and manage all system and contact notifications.</p>
      </div>
      <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
          @csrf
          <button type="submit" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1.5">
            <i data-lucide="check-check" class="w-3.5 h-3.5 text-[#24b47e]"></i>
            Mark All Read
          </button>
        </form>
        <form method="POST" action="{{ route('admin.notifications.delete-all') }}" data-confirm="Are you sure you want to delete ALL notifications?">
          @csrf
          @method('DELETE')
          <button type="submit" class="px-3.5 py-2 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] transition inline-flex items-center gap-1.5">
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            Delete All
          </button>
        </form>
      </div>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden divide-y divide-[#ededed]">
      @forelse ($notifications as $notif)
        <div class="px-5 py-4 flex items-start justify-between gap-4 hover:bg-[#fafafa] {{ $notif->is_read ? '' : 'bg-[#3ecf8e]/5' }}">
          <a href="{{ route('admin.notifications.read', $notif) }}" class="flex-1 flex items-start gap-3">
            <span class="w-2 h-2 rounded-full {{ $notif->is_read ? 'bg-[#dfdfdf]' : 'bg-[#3ecf8e]' }} mt-1.5 shrink-0"></span>
            <div>
              <div class="flex items-center gap-2">
                <p class="text-sm font-medium text-[#171717]">{{ $notif->title }}</p>
                @if (! $notif->is_read)
                  <span class="px-1.5 py-0.5 text-[10px] font-medium rounded bg-[#3ecf8e]/15 text-[#171717]">New</span>
                @endif
              </div>
              <p class="text-xs text-[#707070] mt-0.5">{{ $notif->message }}</p>
              <div class="flex items-center gap-3 mt-1.5">
                <span class="text-[11px] text-[#9a9a9a]">{{ $notif->created_at->diffForHumans() }}</span>
                @if ($notif->url)
                  <span class="text-[11px] font-medium text-[#24b47e]">View details</span>
                @endif
              </div>
            </div>
          </a>

          <form method="POST" action="{{ route('admin.notifications.destroy', $notif) }}" data-confirm="Delete this notification?">
            @csrf
            @method('DELETE')
            <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] inline-flex items-center">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
          </form>
        </div>
      @empty
        <div class="px-5 py-10 text-center text-sm text-[#707070]">No notifications found.</div>
      @endforelse
    </div>

    @if ($notifications->hasPages())
      <div class="pt-2">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>
@endsection
