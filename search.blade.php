{{-- Hasil pencarian. Data: $keyword, $index. --}}
@include(get_view('partials.page-head'), [
  'title' => 'Hasil pencarian',
  'subtitle' => 'Kata kunci <strong class="text-diraja-200">“' . e($keyword) . '”</strong> &middot; ' . ($index instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator ? number_format($index->total(), 0, ',', '.') : count($index)) . ' hasil',
  'icon' => 'fa-magnifying-glass',
  'crumbs' => [['Pencarian', null]],
])

<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
  <form action="{{ url('search') }}" method="get" role="search" class="mb-8">
    <label for="pb-search-page" class="sr-only">Ubah kata kunci</label>
    <div class="flex items-center gap-2 rounded-2xl border border-pandan bg-white p-2 shadow-lembut focus-within:border-selasih-400 focus-within:ring-4 focus-within:ring-selasih-100">
      <i class="fa-solid fa-magnifying-glass pl-3 text-selasih-500" aria-hidden="true"></i>
      <input id="pb-search-page" type="search" name="keyword" value="{{ $keyword }}" required minlength="2" class="h-12 min-w-0 flex-1 bg-transparent text-base outline-none">
      <button type="submit" class="h-12 shrink-0 rounded-xl bg-selasih-700 px-6 font-semibold text-white hover:bg-selasih-800">Cari</button>
    </div>
  </form>

  @if(count($index))
    <div class="space-y-4">
      @foreach($index as $row)
        @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'list', 'showType' => true])
      @endforeach
    </div>
    @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
      {{ $index->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Tidak ada hasil untuk “' . $keyword . '”.', 'hint' => 'Coba kata kunci lain yang lebih umum, misalnya “layanan” atau “pengumuman”.'])
  @endif
</div>
