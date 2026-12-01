@extends('admin.layouts.app')

@section('title', 'FAQ Management')
@section('breadcrumb', 'FAQ')

@section('content')
  <div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Frequently Asked Questions</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage questions and answers displayed on the homepage.</p>
      </div>
      <button type="button" onclick="openFaqModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add FAQ
      </button>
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

    <div class="space-y-3">
      @forelse ($faqs as $faq)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
          <div class="space-y-1.5 flex-1">
            <div class="flex items-center gap-2">
              <span class="text-[11px] font-mono-code px-1.5 py-0.5 rounded bg-[#fafafa] border border-[#ededed] text-[#707070]">#{{ $faq->sort_order }}</span>
              <h3 class="text-sm font-medium text-[#171717]">{{ $faq->question }}</h3>
            </div>
            <p class="text-xs text-[#707070] leading-relaxed">{{ $faq->answer }}</p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button
              type="button"
              onclick='openFaqModal(@json($faq))'
              class="py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center gap-1"
            >
              <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
              Edit
            </button>
            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" data-confirm="Are you sure you want to delete this FAQ?">
              @csrf
              @method('DELETE')
              <button type="submit" class="py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] transition inline-flex items-center justify-center">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              </button>
            </form>
          </div>
        </div>
      @empty
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-8 text-center text-sm text-[#707070]">
          No FAQs found. Click <strong>Add FAQ</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=FaqSeeder</code>.
        </div>
      @endforelse
    </div>

    @if ($faqs->hasPages())
      <div class="pt-2">
        {{ $faqs->links() }}
      </div>
    @endif
  </div>

  <!-- Add / Edit FAQ Modal -->
  <div id="faqModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="faqModalTitle" class="text-sm font-medium text-[#171717]">Add FAQ</h3>
        <button type="button" onclick="closeFaqModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="faqForm" method="POST" action="{{ route('admin.faqs.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="faqMethod" value="POST" />

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Question</label>
          <input type="text" name="question" id="faqQuestion" required placeholder="e.g. Do we need our own payment gateway?" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Answer</label>
          <textarea name="answer" id="faqAnswer" rows="4" required placeholder="Write the answer..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Sort Order</label>
          <input type="number" name="sort_order" id="faqOrder" value="0" min="0" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeFaqModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save FAQ</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const faqStoreUrl = @json(route('admin.faqs.store'));
    const faqUpdateBaseUrl = @json(url('/admin/faqs'));

    function openFaqModal(faq = null) {
      const form = document.getElementById('faqForm');
      const methodInput = document.getElementById('faqMethod');
      const title = document.getElementById('faqModalTitle');

      if (faq) {
        title.textContent = 'Edit FAQ';
        form.action = `${faqUpdateBaseUrl}/${faq.id}`;
        methodInput.value = 'PUT';
        document.getElementById('faqQuestion').value = faq.question || '';
        document.getElementById('faqAnswer').value = faq.answer || '';
        document.getElementById('faqOrder').value = faq.sort_order ?? 0;
      } else {
        title.textContent = 'Add FAQ';
        form.action = faqStoreUrl;
        methodInput.value = 'POST';
        form.reset();
      }

      document.getElementById('faqModal').classList.remove('hidden');
    }

    function closeFaqModal() {
      document.getElementById('faqModal').classList.add('hidden');
    }
  </script>
@endsection
