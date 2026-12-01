@extends('admin.layouts.app')

@section('title', 'Customer Reviews')
@section('breadcrumb', 'Customer Reviews')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-[#171717]">Customer Reviews</h1>
        <p class="text-sm text-[#707070] mt-0.5">Manage school &amp; parent testimonials shown on the homepage.</p>
      </div>
      <button type="button" onclick="openReviewModal()" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition inline-flex items-center gap-1.5 self-start sm:self-auto">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Review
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

    <!-- Reviews Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
      @forelse ($testimonials as $item)
        <div class="bg-white border border-[#dfdfdf] rounded-lg p-5 flex flex-col justify-between space-y-4">
          <div class="space-y-3">
            <div class="flex items-center gap-0.5 text-amber-400">
              @for ($i = 1; $i <= 5; $i++)
                <i data-lucide="star" class="w-4 h-4 {{ $i <= $item->rating ? 'fill-current' : 'text-[#dfdfdf]' }}"></i>
              @endfor
            </div>
            <p class="text-xs text-[#171717] leading-relaxed">"{{ $item->message }}"</p>
          </div>

          <div class="space-y-3 pt-2 border-t border-[#ededed]">
            <div class="flex items-center gap-3">
              @if ($item->photo)
                <img src="{{ str_starts_with($item->photo, 'http') ? $item->photo : asset($item->photo) }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-full object-cover border border-[#dfdfdf]" />
              @else
                <div class="w-10 h-10 rounded-full bg-[#171717] text-white flex items-center justify-center text-xs font-medium shrink-0">
                  <i data-lucide="user" class="w-4 h-4"></i>
                </div>
              @endif
              <div>
                <p class="text-xs font-medium text-[#171717]">{{ $item->name }}</p>
                <p class="text-[11px] text-[#707070]">{{ $item->designation }}</p>
              </div>
            </div>

            <div class="flex items-center gap-2">
              <button
                type="button"
                onclick='openReviewModal(@json($item))'
                class="flex-1 py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition inline-flex items-center justify-center gap-1"
              >
                <i data-lucide="pencil" class="w-3.5 h-3.5 text-[#707070]"></i>
                Edit
              </button>
              <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" data-confirm="Are you sure you want to delete this review from '{{ $item->name }}'?">
                @csrf
                @method('DELETE')
                <button type="submit" class="py-1.5 px-3 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#ff2201]/10 text-[#ff2201] transition inline-flex items-center justify-center">
                  <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full bg-white border border-[#dfdfdf] rounded-lg p-8 text-center text-sm text-[#707070]">
          No customer reviews found. Click <strong>Add Review</strong> or run <code class="font-mono-code text-xs">php artisan db:seed --class=TestimonialSeeder</code>.
        </div>
      @endforelse
    </div>

    @if ($testimonials->hasPages())
      <div class="pt-2">
        {{ $testimonials->links() }}
      </div>
    @endif
  </div>

  <!-- Add / Edit Review Modal -->
  <div id="reviewModal" class="hidden fixed inset-0 !mt-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white border border-[#dfdfdf] rounded-lg max-w-lg w-full shadow-xl my-8 overflow-hidden">
      <div class="px-6 py-4 border-b border-[#ededed] flex items-center justify-between">
        <h3 id="reviewModalTitle" class="text-sm font-medium text-[#171717]">Add Customer Review</h3>
        <button type="button" onclick="closeReviewModal()" class="p-1 rounded hover:bg-[#fafafa] text-[#707070]">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>

      <form id="reviewForm" method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="reviewMethod" value="POST" />

        <div class="flex items-center gap-4">
          <img id="reviewPhotoPreview" src="" alt="Preview" class="hidden w-14 h-14 rounded-full object-cover border border-[#dfdfdf]" />
          <div id="reviewPhotoPlaceholder" class="w-14 h-14 rounded-full bg-[#171717] text-white flex items-center justify-center shrink-0">
            <i data-lucide="user" class="w-6 h-6"></i>
          </div>
          <div class="flex-1">
            <label for="reviewPhoto" class="block text-xs font-medium text-[#171717] mb-1">Reviewer Photo</label>
            <input type="file" id="reviewPhoto" name="photo" accept="image/*" data-preview="#reviewPhotoPreview" data-placeholder="#reviewPhotoPlaceholder" class="block w-full text-xs text-[#707070] file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#dfdfdf] file:text-xs file:font-medium file:bg-[#fafafa] file:text-[#171717] hover:file:bg-[#ededed] cursor-pointer" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Name</label>
            <input type="text" name="name" id="reviewName" required placeholder="e.g. Fatima Begum" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Designation / Location</label>
            <input type="text" name="designation" id="reviewDesignation" required placeholder="e.g. School Admin, Dhaka" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Rating</label>
          <select name="rating" id="reviewRating" class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]">
            <option value="5">5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
            <option value="2">2 Stars</option>
            <option value="1">1 Star</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-medium text-[#171717] mb-1.5">Review Message</label>
          <textarea name="message" id="reviewMessage" rows="3" required placeholder="Write customer feedback..." class="w-full px-3.5 py-2 text-sm bg-white border border-[#dfdfdf] rounded-md text-[#171717] focus:outline-none focus:border-[#3ecf8e] focus:ring-1 focus:ring-[#3ecf8e]"></textarea>
        </div>

        <div class="pt-2 border-t border-[#ededed] flex items-center justify-end gap-2.5">
          <button type="button" onclick="closeReviewModal()" class="px-4 py-2 text-sm font-medium rounded-md border border-[#dfdfdf] bg-white hover:bg-[#fafafa] text-[#171717] transition">Cancel</button>
          <button type="submit" class="px-4 py-2 text-sm font-medium rounded-md bg-[#3ecf8e] hover:bg-[#24b47e] text-[#171717] transition">Save Review</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const reviewStoreUrl = @json(route('admin.testimonials.store'));
    const reviewUpdateBaseUrl = @json(url('/admin/testimonials'));
    const assetBaseUrl = @json(asset(''));

    function openReviewModal(item = null) {
      const form = document.getElementById('reviewForm');
      const methodInput = document.getElementById('reviewMethod');
      const title = document.getElementById('reviewModalTitle');
      const preview = document.getElementById('reviewPhotoPreview');
      const placeholder = document.getElementById('reviewPhotoPlaceholder');

      if (item) {
        title.textContent = 'Edit Customer Review';
        form.action = `${reviewUpdateBaseUrl}/${item.id}`;
        methodInput.value = 'PUT';
        document.getElementById('reviewName').value = item.name || '';
        document.getElementById('reviewDesignation').value = item.designation || '';
        document.getElementById('reviewRating').value = item.rating || 5;
        document.getElementById('reviewMessage').value = item.message || '';

        if (item.photo) {
          preview.src = item.photo.startsWith('http') ? item.photo : assetBaseUrl + item.photo;
          preview.classList.remove('hidden');
          placeholder.classList.add('hidden');
        } else {
          preview.classList.add('hidden');
          placeholder.classList.remove('hidden');
        }
      } else {
        title.textContent = 'Add Customer Review';
        form.action = reviewStoreUrl;
        methodInput.value = 'POST';
        form.reset();
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
      }

      document.getElementById('reviewModal').classList.remove('hidden');
    }

    function closeReviewModal() {
      document.getElementById('reviewModal').classList.add('hidden');
    }
  </script>
@endsection
