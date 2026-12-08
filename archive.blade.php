{{-- Arsip tulisan per periode. Data: $title, $icon, $index. --}}
@php $pbModule = current_module(); @endphp

@include(get_view('partials.page-head'), [
  'title' => $title ?? 'Arsip',
  'icon' => $icon ?? 'fa-archive',
  'crumbs' => array_values(array_filter([
      $pbModule ? [$pbModule->title, url($pbModule->name)] : null,
      [$title ?? 'Arsip', null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <div class="lg:col-span-8">
    @if(count($index))
      <div class="space-y-4">
        @foreach($index as $row)
          @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'list'])
        @endforeach
      </div>
      @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
        {{ $index->links(get_view('partials.pagination')) }}
      @endif
    @else
      @include(get_view('partials.empty'), ['message' => 'Tidak ada tulisan pada periode ini.'])
    @endif
  </div>
  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
