{{-- Tulisan per tag. Data: $tag, $index. --}}
@include(get_view('partials.page-head'), [
  'title' => '#' . $tag->name,
  'subtitle' => number_format($index->total(), 0, ',', '.') . ' tulisan dengan tag ini',
  'icon' => 'fa-hashtag',
  'crumbs' => [['Tag', null], [$tag->name, null]],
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
    @include(get_view('partials.empty'), ['message' => 'Belum ada tulisan dengan tag ini.'])
  @endif
</div>
