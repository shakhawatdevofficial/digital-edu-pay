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

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#fafafa] border-b border-[#ededed] text-[#707070] uppercase">
              <th class="px-4 py-3 font-medium">Ticket #</th>
              <th class="px-4 py-3 font-medium">From</th>
              <th class="px-4 py-3 font-medium">Subject</th>
              <th class="px-4 py-3 font-medium">Category &amp; Priority</th>
              <th class="px-4 py-3 font-medium">Status</th>
              <th class="px-4 py-3 font-medium">Created</th>
              <th class="px-4 py-3 font-medium text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed]">
            @forelse ($tickets as $ticket)
              <tr class="hover:bg-[#fafafa]">
                <td class="px-4 py-3 font-mono-code font-semibold text-[#24b47e]">#{{ $ticket->ticket_number }}</td>
                <td class="px-4 py-3">
                  <p class="font-medium text-[#171717]">{{ $ticket->user?->name ?? 'User' }}</p>
                  <p class="text-[11px] text-[#707070]">{{ ucfirst($ticket->role) }} &middot; {{ $ticket->user?->email }}</p>
                </td>
                <td class="px-4 py-3 font-medium text-[#171717]">{{ $ticket->subject }}</td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $ticket->category }}</span>
                  <span class="px-2 py-0.5 rounded ml-1 {{ $ticket->priority === 'high' ? 'bg-rose-50 text-rose-700' : ($ticket->priority === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ ucfirst($ticket->priority) }}</span>
                </td>
                <td class="px-4 py-3">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $ticket->status === 'open' ? 'bg-amber-50 text-amber-700' : ($ticket->status === 'answered' ? 'bg-[#3ecf8e]/15 text-[#24b47e]' : 'bg-slate-100 text-slate-600') }}">
                    {{ ucfirst($ticket->status) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-[#707070]">{{ $ticket->created_at->diffForHumans() }}</td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('admin.tickets.show', $ticket) }}" class="px-3 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#3ecf8e]/15 hover:border-[#3ecf8e] text-[#171717] transition inline-flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-3.5 h-3.5 text-[#24b47e]"></i>
                    View Details
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-4 py-8 text-center text-[#707070]">No support tickets found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div>{{ $tickets->links() }}</div>
  </div>
@endsection
