{{-- Perangkat daerah per kelompok. Data: $index, $category. --}}
@php $pbCats = query()->index_category('unit-kerja'); @endphp

@include(get_view('partials.page-head'), [
  'title' => $category->name,
  'subtitle' => 'Perangkat daerah dalam kelompok ' . e($category->name) . '.',
  'icon' => 'fa-building-columns',
  'crumbs' => [['Perangkat Daerah', url('unit-kerja')], [$category->name, null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  <nav aria-label="Kelompok perangkat daerah" class="scrollbar-none -mx-1 mb-8 flex gap-2 overflow-x-auto px-1 pb-1">
    <a href="{{ url('unit-kerja') }}" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">Semua</a>
    @foreach($pbCats as $cat)
      @if($cat->slug === $category->slug)
        <span aria-current="page" class="shrink-0 whitespace-nowrap rounded-full bg-selasih-700 px-4 py-2 text-sm font-semibold text-white">{{ $cat->name }} ({{ $cat->posts_count }})</span>
      @else
        <a href="{{ $cat->link }}" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $cat->name }} <span class="text-redup">({{ $cat->posts_count }})</span></a>
      @endif
    @endforeach
    <a href="{{ url('kelurahan-desa') }}" class="shrink-0 whitespace-nowrap rounded-full border border-diraja-200 bg-diraja-50 px-4 py-2 text-sm font-semibold text-diraja-800 hover:bg-diraja-100">Kelurahan &amp; Desa</a>
  </nav>

  @if(count($index))
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      @foreach($index as $unit)
        @include(get_view('partials.unit-card'), ['unit' => $unit])
      @endforeach
    </div>
    @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
      {{ $index->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada perangkat daerah di kelompok ini.'])
  @endif
</div>
