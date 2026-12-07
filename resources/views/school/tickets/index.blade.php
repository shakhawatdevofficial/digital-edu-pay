@extends('school.layouts.app')

@section('title', 'Support Tickets')
@section('breadcrumb', 'Support Tickets')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Support Tickets</h1>
        <p class="text-sm text-[#707070] mt-0.5">Need technical or billing help? Create a support ticket for our admin team.</p>
      </div>
      <button type="button" onclick="document.getElementById('ticketModal').classList.remove('hidden')" class="px-4 py-2 text-sm font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        New Ticket
      </button>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if ($errors->any())
      <div class="px-4 py-3 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      @if ($tickets->isEmpty())
        <div class="p-10 text-center text-sm text-[#707070]">
          No support tickets yet. Click <strong>New Ticket</strong> if you need assistance.
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#ededed] bg-[#fafafa] text-[11px] font-medium uppercase tracking-wider text-[#707070]">
                <th class="px-5 py-3">Ticket</th>
                <th class="px-5 py-3">Subject</th>
                <th class="px-5 py-3">Category</th>
                <th class="px-5 py-3">Priority</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Replies</th>
                <th class="px-5 py-3">Created</th>
                <th class="px-5 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#ededed] text-sm">
              @foreach ($tickets as $ticket)
                <tr class="hover:bg-[#fafafa] transition">
                  <td class="px-5 py-3.5 font-mono-code text-xs font-semibold text-emerald-700">#{{ $ticket->ticket_number }}</td>
                  <td class="px-5 py-3.5 font-medium text-[#171717]">
                    <a href="{{ route('school.tickets.show', $ticket) }}" class="hover:text-emerald-600 transition">{{ $ticket->subject }}</a>
                  </td>
                  <td class="px-5 py-3.5 text-xs text-[#707070]">{{ $ticket->category }}</td>
                  <td class="px-5 py-3.5">
                    <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $ticket->priority === 'high' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($ticket->priority) }}</span>
                  </td>
                  <td class="px-5 py-3.5">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $ticket->status === 'open' ? 'bg-amber-50 text-amber-700' : ($ticket->status === 'answered' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600') }}">
                      {{ ucfirst($ticket->status) }}
                    </span>
                  </td>
                  <td class="px-5 py-3.5 text-xs text-[#707070]">{{ $ticket->replies->count() }}</td>
                  <td class="px-5 py-3.5 text-xs text-[#707070]">{{ $ticket->created_at->diffForHumans() }}</td>
                  <td class="px-5 py-3.5 text-right">
                    <a href="{{ route('school.tickets.show', $ticket) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-md transition">
                      Details
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <div>{{ $tickets->links() }}</div>
  </div>

  <!-- Create Ticket Modal -->
  <div id="ticketModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 class="text-sm font-medium text-[#171717]">Create Support Ticket</h3>
        <button type="button" onclick="document.getElementById('ticketModal').classList.add('hidden')" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
      <form method="POST" action="{{ route('school.tickets.store') }}" class="p-6 space-y-4">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Category</label>
            <select name="category" required class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
              <option value="Technical">Technical</option>
              <option value="Billing">Billing</option>
              <option value="General">General</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Priority</label>
            <select name="priority" required class="w-full px-3 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Subject</label>
          <input type="text" name="subject" required placeholder="Brief summary of your issue" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Message</label>
          <textarea name="message" rows="4" required placeholder="Describe your issue in detail..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md"></textarea>
        </div>
        <div class="pt-2 border-t border-[#ededed] flex justify-end gap-2">
          <button type="button" onclick="document.getElementById('ticketModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-emerald-600 hover:bg-emerald-700 text-white">Submit Ticket</button>
        </div>
      </form>
    </div>
  </div>
@endsection
