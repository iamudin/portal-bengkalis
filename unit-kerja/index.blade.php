{{-- Daftar perangkat daerah (unit kerja induk). --}}
@php
  $pbUnits = paginate(collect(query()->index_sort('unit-kerja'))->where('parent_id', ''), 12);
  $pbCats = query()->index_category('unit-kerja');
@endphp

@include(get_view('partials.page-head'), [
  'title' => 'Perangkat Daerah',
  'subtitle' => 'Alamat, kontak, dan situs resmi organisasi perangkat daerah di lingkungan Pemerintah Kabupaten Bengkalis.',
  'icon' => 'fa-building-columns',
  'crumbs' => [['Perangkat Daerah', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($pbCats))
    <nav aria-label="Kelompok perangkat daerah" class="scrollbar-none -mx-1 mb-8 flex gap-2 overflow-x-auto px-1 pb-1">
      <span aria-current="page" class="shrink-0 rounded-full bg-selasih-700 px-4 py-2 text-sm font-semibold text-white">Semua</span>
      @foreach($pbCats as $cat)
        <a href="{{ $cat->link }}" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $cat->name }} <span class="text-redup">({{ $cat->posts_count }})</span></a>
      @endforeach
      <a href="{{ url('kelurahan-desa') }}" class="shrink-0 whitespace-nowrap rounded-full border border-diraja-200 bg-diraja-50 px-4 py-2 text-sm font-semibold text-diraja-800 hover:bg-diraja-100">Kelurahan &amp; Desa</a>
    </nav>
  @endif

  @if($pbUnits->count())
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      @foreach($pbUnits as $unit)
        @include(get_view('partials.unit-card'), ['unit' => $unit])
      @endforeach
    </div>
    {{ $pbUnits->links(get_view('partials.pagination')) }}
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada data perangkat daerah.'])
  @endif
</div>
