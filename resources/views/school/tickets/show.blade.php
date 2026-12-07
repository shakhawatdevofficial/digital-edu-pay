@extends('school.layouts.app')

@section('title', 'Ticket #' . $ticket->ticket_number . ' — Institute Panel')
@section('page_title', 'Ticket Details')

@section('content')
  <div class="space-y-6">
    <div>
      <a href="{{ route('school.tickets.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#707070] hover:text-[#171717] transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Back to Support Tickets</span>
      </a>
    </div>

    @if (session('success'))
      <div class="p-3.5 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
        {{ session('success') }}
      </div>
    @endif
    @if (session('error'))
      <div class="p-3.5 rounded-md bg-rose-50 border border-rose-200 text-xs text-rose-700">
        {{ session('error') }}
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2">
          <span class="font-mono-code text-xs font-semibold text-emerald-700">#{{ $ticket->ticket_number }}</span>
          <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">{{ $ticket->category }}</span>
          <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $ticket->priority === 'high' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($ticket->priority) }}</span>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $ticket->status === 'open' ? 'bg-amber-50 text-amber-700' : ($ticket->status === 'answered' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600') }}">
          {{ ucfirst($ticket->status) }}
        </span>
      </div>

      <div>
        <h1 class="text-lg font-semibold text-[#171717]">{{ $ticket->subject }}</h1>
        <p class="text-xs text-[#707070] mt-1">Created {{ $ticket->created_at->format('d M Y, h:i A') }} ({{ $ticket->created_at->diffForHumans() }})</p>
      </div>

      <div class="p-4 rounded-md bg-[#fafafa] border border-[#ededed] text-sm text-[#171717] whitespace-pre-line">{{ $ticket->message }}</div>

      <div class="space-y-3 pt-2">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-[#707070]">Replies ({{ $ticket->replies->count() }})</h2>
        @if ($ticket->replies->isEmpty())
          <p class="text-xs text-[#707070] italic">No replies yet. Our support team will respond shortly.</p>
        @else
          <div class="space-y-2.5 pl-4 border-l-2 border-emerald-500">
            @foreach ($ticket->replies as $reply)
              @php $isAdminReply = $reply->user_id !== $ticket->user_id; @endphp
              <div class="p-3.5 rounded-md {{ $isAdminReply ? 'bg-emerald-50/70 border border-emerald-200' : 'bg-slate-50 border border-slate-200' }} text-xs space-y-1">
                <div class="flex items-center justify-between text-[#707070]">
                  <strong class="{{ $isAdminReply ? 'text-emerald-800' : 'text-[#171717]' }}">
                    {{ $isAdminReply ? ($reply->user?->name ?? 'Admin') . ' (Admin Reply)' : 'You' }}
                  </strong>
                  <span>{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <p class="text-sm text-[#171717] whitespace-pre-line">{{ $reply->message }}</p>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      @if ($ticket->status !== 'closed')
        <form method="POST" action="{{ route('school.tickets.reply', $ticket) }}" class="pt-3 border-t border-[#ededed] space-y-3">
          @csrf
          <label class="block text-xs font-medium text-[#171717]">Send a Reply</label>
          <textarea name="message" rows="3" required placeholder="Write your reply..." class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md focus:outline-none focus:border-emerald-500"></textarea>
          <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-md transition">Send Reply</button>
          </div>
        </form>
      @else
        <div class="p-3 rounded-md bg-slate-50 border border-slate-200 text-xs text-slate-600">
          This ticket is closed and cannot receive new replies.
        </div>
      @endif
    </div>
  </div>
@endsection
