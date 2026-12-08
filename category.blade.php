{{-- Daftar tulisan dalam satu kategori. --}}
@php
  $pbModule = $module ?? get_module($category->type);
  $pbCats = query()->index_category($category->type);
  $pbVariant = in_array($category->type, ['pengumuman']) ? 'list' : 'grid';
@endphp

@include(get_view('partials.page-head'), [
  'title' => $category->name,
  'subtitle' => e($category->description ?: ($pbModule->title . ' dalam kategori ' . $category->name)),
  'icon' => $pbModule->icon ?? null,
  'crumbs' => [[$pbModule->title, url($category->type)], [$category->name, null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($pbCats) > 1)
    <nav aria-label="Kategori" class="scrollbar-none -mx-1 mb-8 flex gap-2 overflow-x-auto px-1 pb-1">
      <a href="{{ url($category->type) }}" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">Semua</a>
      @foreach($pbCats as $cat)
        @if($cat->slug === $category->slug)
          <span aria-current="page" class="shrink-0 whitespace-nowrap rounded-full bg-selasih-700 px-4 py-2 text-sm font-semibold text-white">{{ $cat->name }}</span>
        @else
          <a href="{{ $cat->link }}" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $cat->name }}</a>
        @endif
      @endforeach
    </nav>
  @endif

  @if(count($index))
    <div class="{{ $pbVariant === 'list' ? 'mx-auto max-w-4xl space-y-4' : 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3' }}">
      @foreach($index as $row)
        @include(get_view('partials.post-card'), ['row' => $row, 'variant' => $pbVariant])
      @endforeach
    </div>
    @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
      {{ $index->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada tulisan di kategori ini.'])
  @endif
</div>
