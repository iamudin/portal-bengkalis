@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center gap-3">
    <ul class="flex flex-wrap items-center justify-center gap-1.5">
      @if ($paginator->onFirstPage())
        <li><span class="flex h-11 min-w-11 items-center justify-center rounded-xl border border-pandan bg-white/60 px-3 text-redup/50" aria-disabled="true"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i><span class="sr-only">Sebelumnya</span></span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-11 min-w-11 items-center justify-center rounded-xl border border-pandan bg-white px-3 text-selasih-800 transition hover:border-selasih-300 hover:bg-selasih-50"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i><span class="sr-only">Sebelumnya</span></a></li>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <li class="hidden sm:block"><span class="flex h-11 min-w-11 items-center justify-center px-2 text-redup">{{ $element }}</span></li>
        @endif
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li><span aria-current="page" class="flex h-11 min-w-11 items-center justify-center rounded-xl bg-selasih-700 px-3 font-semibold text-white shadow-lembut">{{ $page }}</span></li>
            @else
              <li class="{{ abs($page - $paginator->currentPage()) > 1 ? 'hidden sm:block' : '' }}"><a href="{{ $url }}" class="flex h-11 min-w-11 items-center justify-center rounded-xl border border-pandan bg-white px-3 text-selasih-800 transition hover:border-selasih-300 hover:bg-selasih-50" aria-label="Halaman {{ $page }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-11 min-w-11 items-center justify-center rounded-xl border border-pandan bg-white px-3 text-selasih-800 transition hover:border-selasih-300 hover:bg-selasih-50"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i><span class="sr-only">Berikutnya</span></a></li>
      @else
        <li><span class="flex h-11 min-w-11 items-center justify-center rounded-xl border border-pandan bg-white/60 px-3 text-redup/50" aria-disabled="true"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i><span class="sr-only">Berikutnya</span></span></li>
      @endif
    </ul>
    <p class="text-sm text-redup">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} &middot; {{ $paginator->total() }} data</p>
  </nav>
@endif
