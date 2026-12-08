{{-- Dokumen unduhan per kategori. Data: $index, $category. --}}
@php $pbCats = query()->index_category('download'); @endphp

@include(get_view('partials.page-head'), [
  'title' => $category->name,
  'subtitle' => 'Dokumen dalam kategori ' . e($category->name) . '.',
  'icon' => 'fa-file-arrow-down',
  'crumbs' => [['Unduhan', url('download')], [$category->name, null]],
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <div class="min-w-0 lg:col-span-8">
    <nav aria-label="Kategori dokumen" class="scrollbar-none -mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1">
      <a href="{{ url('download') }}" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">Semua</a>
      @foreach($pbCats as $cat)
        @if($cat->slug === $category->slug)
          <span aria-current="page" class="shrink-0 whitespace-nowrap rounded-full bg-selasih-700 px-4 py-2 text-sm font-semibold text-white">{{ $cat->name }} ({{ $cat->posts_count }})</span>
        @else
          <a href="{{ $cat->link }}" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $cat->name }} <span class="text-redup">({{ $cat->posts_count }})</span></a>
        @endif
      @endforeach
    </nav>

    @if(count($index))
      <ul class="space-y-3">
        @foreach($index as $row)
          @include(get_view('partials.file-row'), ['row' => $row])
        @endforeach
      </ul>
      @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
        {{ $index->links(get_view('partials.pagination')) }}
      @endif
    @else
      @include(get_view('partials.empty'), ['message' => 'Belum ada dokumen di kategori ini.'])
    @endif
  </div>
  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
