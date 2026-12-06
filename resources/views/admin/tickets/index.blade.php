@extends('admin.layouts.app')

@section('title', 'Support Tickets')
@section('breadcrumb', 'Support Tickets')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Support Tickets</h1>
        <p class="text-sm text-[#707070] mt-0.5">View and reply to support tickets from schools and parents.</p>
      </div>

      <form method="GET" action="{{ route('admin.tickets.index') }}" class="flex flex-wrap items-center gap-2">
        @if (request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}" />
        @endif
        <select name="role" onchange="this.form.submit()" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
          <option value="">All Roles</option>
          <option value="school" {{ request('role') === 'school' ? 'selected' : '' }}>School</option>
          <option value="parent" {{ request('role') === 'parent' ? 'selected' : '' }}>Parent</option>
        </select>
      </form>
    </div>

    <!-- Status Tabs -->
    <div class="flex flex-wrap items-center gap-2 border-b border-[#ededed] pb-3">
      @php
        $tabs = [
          '' => 'All Tickets',
          'open' => 'Open',
          'answered' => 'Answered',
          'closed' => 'Closed',
        ];
        $currentStatus = request('status', '');
      @endphp
      @foreach ($tabs as $val => $label)
        <a
          href="{{ route('admin.tickets.index', array_filter(['status' => $val, 'role' => request('role')])) }}"
          class="px-4 py-1.5 text-xs font-medium rounded-full transition {{ $currentStatus === $val ? 'bg-[#3ecf8e] text-[#171717]' : 'bg-white border border-[#dfdfdf] text-[#707070] hover:text-[#171717]' }}"
        >
          {{ $label }}
        </a>
      @endforeach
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

    <div class="space-y-4">
      @forelse ($tickets as $ticket)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono-code text-xs font-semibold text-[#24b47e]">#{{ $ticket->ticket_number }}</span>
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">{{ ucfirst($ticket->role) }}</span>
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">{{ $ticket->category }}</span>
                <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $ticket->priority === 'high' ? 'bg-rose-50 text-rose-700' : ($ticket->priority === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                  {{ ucfirst($ticket->priority) }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $ticket->status === 'open' ? 'bg-amber-50 text-amber-700' : ($ticket->status === 'answered' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : 'bg-slate-100 text-slate-600') }}">
                  {{ ucfirst($ticket->status) }}
                </span>
              </div>
              <h3 class="text-base font-medium text-[#171717]">{{ $ticket->subject }}</h3>
              <p class="text-xs text-[#707070]">
                From: <strong class="text-[#171717]">{{ $ticket->user?->name ?? 'User' }}</strong> ({{ $ticket->user?->email }}) &middot; {{ $ticket->created_at->diffForHumans() }}
              </p>
            </div>

            @if ($ticket->status !== 'closed')
              <form method="POST" action="{{ route('admin.tickets.close', $ticket) }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#707070] transition">
                  Close Ticket
                </button>
              </form>
            @endif
          </div>

          <div class="p-3.5 rounded-md bg-[#fafafa] border border-[#ededed] text-sm text-[#171717] whitespace-pre-line">{{ $ticket->message }}</div>

          @if ($ticket->replies->isNotEmpty())
            <div class="space-y-2.5 pl-4 border-l-2 border-[#3ecf8e]">
              @foreach ($ticket->replies as $reply)
                <div class="p-3 rounded-md bg-[#3ecf8e]/10 border border-[#3ecf8e]/25 text-xs space-y-1">
                  <div class="flex items-center justify-between text-[#707070]">
                    <strong class="text-[#171717]">{{ $reply->user?->name ?? 'Admin' }} (Admin)</strong>
                    <span>{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                  </div>
                  <p class="text-sm text-[#171717] whitespace-pre-line">{{ $reply->message }}</p>
                </div>
              @endforeach
            </div>
          @endif

          @if ($ticket->status !== 'closed')
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" class="pt-3 border-t border-[#ededed] space-y-3">
              @csrf
              <textarea name="message" rows="2" required placeholder="Write your reply (will be sent via email queue & in-app notification)..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
              <div class="flex items-center justify-between gap-3">
                <select name="status" class="px-3 py-1.5 text-xs bg-white border border-[#dfdfdf] rounded-md">
                  <option value="answered">Mark as Answered</option>
                  <option value="closed">Reply &amp; Close</option>
                </select>
                <button type="submit" class="px-4 py-2 text-xs font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5">
                  <i data-lucide="send" class="w-3.5 h-3.5"></i>
                  Send Reply
                </button>
              </div>
            </form>
          @else
            <div class="pt-3 border-t border-[#ededed] text-xs text-[#707070] flex items-center gap-1.5">
              <i data-lucide="lock" class="w-3.5 h-3.5"></i>
              <span>This ticket is closed.</span>
            </div>
          @endif
        </div>
      @empty
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-10 text-center text-sm text-[#707070]">
          No support tickets found.
        </div>
      @endforelse
    </div>

    <div>{{ $tickets->links() }}</div>
  </div>
@endsection
