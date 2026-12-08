{{-- Daftar penulis. Data: $author. --}}
@include(get_view('partials.page-head'), [
  'title' => 'Penulis',
  'icon' => 'fa-users',
  'crumbs' => [['Penulis', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($author))
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
      @foreach($author as $row)
        <a href="{{ url($row->url) }}" class="group flex flex-col items-center rounded-2xl border border-pandan bg-white p-5 text-center shadow-lembut transition hover:-translate-y-0.5 hover:shadow-angkat">
          @if(!empty($row->photo))
            <img src="{{ $row->photo }}" alt="" class="h-20 w-20 rounded-full object-cover ring-4 ring-selasih-50">
          @else
            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-selasih-100 font-display text-2xl font-semibold text-selasih-700">{{ mb_strtoupper(mb_substr($row->name, 0, 1)) }}</span>
          @endif
          <span class="mt-3 font-semibold text-tinta group-hover:text-selasih-700">{{ $row->name }}</span>
        </a>
      @endforeach
    </div>
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada penulis.'])
  @endif
</div>
