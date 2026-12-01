@extends('admin.layouts.app')

@section('title', 'Contacts')
@section('breadcrumb', 'Contacts')

@section('content')
  <div class="space-y-6">
    <div>
      <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Contacts</h1>
      <p class="text-sm text-[#707070] mt-0.5">Messages submitted from the homepage Contact Us form.</p>
    </div>

    @if (session('success'))
      <div class="px-4 py-3 rounded-md bg-[#3ecf8e]/15 border border-[#3ecf8e]/40 text-[#171717] text-xs font-medium flex items-center gap-2">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#24b47e] shrink-0"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <div class="bg-white border border-[#dfdfdf] rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-[#fafafa] border-b border-[#ededed] text-xs text-[#707070]">
            <tr>
              <th class="px-5 py-3 font-medium">Sender</th>
              <th class="px-5 py-3 font-medium">Contact</th>
              <th class="px-5 py-3 font-medium">Subject &amp; Message</th>
              <th class="px-5 py-3 font-medium">Status</th>
              <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#ededed] text-xs">
            @forelse ($contacts as $contact)
              <tr class="hover:bg-[#fafafa] {{ $contact->is_read ? '' : 'bg-[#3ecf8e]/5' }}">
                <td class="px-5 py-4 align-top">
                  <p class="font-medium text-[#171717]">{{ $contact->name }}</p>
                  <p class="text-[11px] text-[#9a9a9a] mt-0.5">{{ $contact->created_at->diffForHumans() }}</p>
                </td>
                <td class="px-5 py-4 align-top space-y-0.5">
                  <p class="text-[#171717]">{{ $contact->email }}</p>
                  <p class="font-mono-code text-[#707070]">{{ $contact->phone }}</p>
                </td>
                <td class="px-5 py-4 align-top max-w-md">
                  <p class="font-medium text-[#171717]">{{ $contact->subject }}</p>
                  <p class="text-[#707070] mt-1 leading-relaxed">{{ $contact->message }}</p>
                </td>
                <td class="px-5 py-4 align-top">
                  @if ($contact->is_read)
                    <span class="px-2 py-0.5 rounded bg-[#fafafa] border border-[#dfdfdf] text-[#707070] font-medium">Read</span>
                  @else
                    <span class="px-2 py-0.5 rounded bg-[#3ecf8e]/15 text-[#171717] font-medium">New</span>
                  @endif
                </td>
                <td class="px-5 py-4 align-top text-right space-x-1.5 whitespace-nowrap">
                  @if (! $contact->is_read)
                    <form method="POST" action="{{ route('admin.contacts.read', $contact) }}" class="inline">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] inline-flex items-center gap-1">
                        <i data-lucide="check" class="w-3 h-3 text-[#24b47e]"></i> Mark Read
                      </button>
                    </form>
                  @endif
                  <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" class="inline" data-confirm="Delete message from '{{ $contact->name }}'?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="py-1 px-2.5 text-xs font-medium rounded border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] inline-flex items-center">
                      <i data-lucide="trash-2" class="w-3 h-3"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-[#707070]">No contact messages yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($contacts->hasPages())
        <div class="px-5 py-3 border-t border-[#ededed]">
          {{ $contacts->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
