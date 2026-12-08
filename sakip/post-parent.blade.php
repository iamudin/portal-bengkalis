{{-- Dokumen SAKIP milik satu perangkat daerah. Data: $index, $title, $module. --}}
@include(get_view('partials.page-head'), [
  'title' => $title ?? 'Dokumen SAKIP',
  'icon' => 'fa-chart-line',
  'crumbs' => [['SAKIP', url('sakip')], [$title ?? '', null]],
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <div class="min-w-0 lg:col-span-8">
    @if(count($index))
      <ul class="space-y-3">
        @foreach($index as $row)
          @include(get_view('partials.file-row'), ['row' => $row, 'showCategory' => true])
        @endforeach
      </ul>
      @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
        {{ $index->links(get_view('partials.pagination')) }}
      @endif
    @else
      @include(get_view('partials.empty'), ['message' => 'Belum ada dokumen SAKIP untuk perangkat daerah ini.'])
    @endif
  </div>
  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
