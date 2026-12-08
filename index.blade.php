{{-- Daftar tulisan umum untuk modul yang tidak punya tampilan khusus. --}}
@php
  $pbModule = $module ?? current_module();
  $pbItems = $index ?? [];
  $pbPaged = $pbItems instanceof \Illuminate\Contracts\Pagination\Paginator;
  $pbCats = !empty($pbModule?->form?->category) ? query()->index_category($pbModule->name) : collect();
  $pbVariant = in_array($pbModule?->name, ['pengumuman']) ? 'list' : 'grid';
@endphp

@include(get_view('partials.page-head'), [
  'title' => $pbModule->title ?? 'Daftar',
  'subtitle' => e($pbModule->description ?? ''),
  'icon' => $pbModule->icon ?? null,
  'crumbs' => [[$pbModule->title ?? 'Daftar', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($pbCats))
    <nav aria-label="Kategori" class="scrollbar-none -mx-1 mb-8 flex gap-2 overflow-x-auto px-1 pb-1">
      <a href="{{ url($pbModule->name) }}" aria-current="page" class="shrink-0 rounded-full bg-selasih-700 px-4 py-2 text-sm font-semibold text-white">Semua</a>
      @foreach($pbCats as $cat)
        <a href="{{ $cat->link }}" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $cat->name }} <span class="text-redup">({{ $cat->posts_count ?? 0 }})</span></a>
      @endforeach
    </nav>
  @endif

  @if(count($pbItems))
    <div class="{{ $pbVariant === 'list' ? 'mx-auto max-w-4xl space-y-4' : 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3' }}">
      @foreach($pbItems as $row)
        @include(get_view('partials.post-card'), ['row' => $row, 'variant' => $pbVariant])
      @endforeach
    </div>
    @if($pbPaged)
      {{ $pbItems->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada ' . strtolower($pbModule->title ?? 'data') . ' yang diterbitkan.'])
  @endif
</div>
