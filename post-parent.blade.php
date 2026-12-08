{{-- Tulisan milik satu induk (mis. berita per unit kerja). Data: $title, $icon, $index, $module. --}}
@include(get_view('partials.page-head'), [
  'title' => $title ?? ($module->title ?? 'Daftar'),
  'icon' => $icon ?? ($module->icon ?? null),
  'crumbs' => [[$module->title ?? 'Daftar', url($module->name ?? '/')], [$title ?? '', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($index))
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($index as $row)
        @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'grid'])
      @endforeach
    </div>
    @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
      {{ $index->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada data.'])
  @endif
</div>
