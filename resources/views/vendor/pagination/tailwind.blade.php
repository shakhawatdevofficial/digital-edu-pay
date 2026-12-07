@if ($paginator->hasPages())
  <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
    <div class="text-xs text-[#707070]">
      Showing
      <span class="font-semibold text-[#171717]">{{ $paginator->firstItem() }}</span>
      to
      <span class="font-semibold text-[#171717]">{{ $paginator->lastItem() }}</span>
      of
      <span class="font-semibold text-[#171717]">{{ $paginator->total() }}</span>
      results
    </div>

    <div class="inline-flex items-center gap-1">
      {{-- Previous Page Link --}}
      @if ($paginator->onFirstPage())
        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}"
              class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium rounded-md border border-[#ededed] bg-[#fafafa] text-[#b0b0b0] cursor-not-allowed">
          &lsaquo; Prev
        </span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
           class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#171717] hover:border-[#3ecf8e] hover:bg-[#e6f7ef] hover:text-[#15803d] transition">
          &lsaquo; Prev
        </a>
      @endif

      {{-- Pagination Elements --}}
      @foreach ($elements as $element)
        @if (is_string($element))
          <span aria-disabled="true" class="px-2 py-1.5 text-xs text-[#707070]">{{ $element }}</span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span aria-current="page"
                    class="inline-flex items-center justify-center min-w-[30px] px-2.5 py-1.5 text-xs font-semibold rounded-md bg-[#15803d] text-white border border-[#15803d] shadow-xs">
                {{ $page }}
              </span>
            @else
              <a href="{{ $url }}"
                 class="inline-flex items-center justify-center min-w-[30px] px-2.5 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#171717] hover:border-[#3ecf8e] hover:bg-[#e6f7ef] hover:text-[#15803d] transition">
                {{ $page }}
              </a>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next Page Link --}}
      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
           class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium rounded-md border border-[#dfdfdf] bg-white text-[#171717] hover:border-[#3ecf8e] hover:bg-[#e6f7ef] hover:text-[#15803d] transition">
          Next &rsaquo;
        </a>
      @else
        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}"
              class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-medium rounded-md border border-[#ededed] bg-[#fafafa] text-[#b0b0b0] cursor-not-allowed">
          Next &rsaquo;
        </span>
      @endif
    </div>
  </nav>
@endif
