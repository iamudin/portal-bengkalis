{{-- Tulisan dari satu penulis. Data: $index. --}}
@php $pbAuthor = $index->first()?->user?->name ?? str_replace('Author: ', '', (string) config('modules.page_name')); @endphp

@include(get_view('partials.page-head'), [
  'title' => $pbAuthor ?: 'Penulis',
  'subtitle' => number_format($index->total(), 0, ',', '.') . ' tulisan',
  'icon' => 'fa-user-pen',
  'crumbs' => [['Penulis', url('author')], [$pbAuthor ?: 'Penulis', null]],
])

<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($index))
    <div class="space-y-4">
      @foreach($index as $row)
        @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'list', 'showType' => true])
      @endforeach
    </div>
    {{ $index->links(get_view('partials.pagination')) }}
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada tulisan dari penulis ini.'])
  @endif
</div>
