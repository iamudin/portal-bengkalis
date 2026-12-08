{{-- SAKIP: daftar perangkat daerah beserta jumlah dokumennya. --}}
@php
  $pbUnits = query()->withTenant()->select('id', 'parent_id', 'title', 'url', 'data_field', 'slug')
      ->withCount(['childs as sakip_count' => fn ($q) => $q->where('type', 'sakip')->published()])
      ->onType('unit-kerja')->published()->whereNull('parent_id')->orderBy('sort')->get();
  $pbTotal = $pbUnits->sum('sakip_count');
@endphp

@include(get_view('partials.page-head'), [
  'title' => 'Dokumen SAKIP',
  'subtitle' => 'Sistem Akuntabilitas Kinerja Instansi Pemerintah &middot; ' . number_format($pbTotal, 0, ',', '.') . ' dokumen dari ' . $pbUnits->count() . ' perangkat daerah.',
  'icon' => 'fa-chart-line',
  'crumbs' => [['SAKIP', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-pb-filter>
  <div class="mb-8 max-w-xl">
    <label for="pb-sakip-cari" class="sr-only">Cari perangkat daerah</label>
    <div class="flex items-center gap-2 rounded-xl border border-pandan bg-white px-3 shadow-lembut focus-within:border-selasih-400 focus-within:ring-2 focus-within:ring-selasih-200">
      <i class="fa-solid fa-magnifying-glass text-selasih-500" aria-hidden="true"></i>
      <input id="pb-sakip-cari" type="search" placeholder="Cari perangkat daerah…" autocomplete="off" class="h-12 min-w-0 flex-1 bg-transparent outline-none placeholder:text-redup/70" data-pb-filter-input>
    </div>
  </div>

  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($pbUnits as $pd)
      <a href="{{ url('sakip/unit-kerja/' . $pd->slug) }}" data-pb-filter-item data-text="{{ $pd->title }}" class="group flex items-center gap-4 rounded-2xl border border-pandan bg-white p-4 shadow-lembut transition hover:-translate-y-0.5 hover:border-selasih-200 hover:shadow-angkat">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-selasih-50 text-selasih-600 ring-1 ring-selasih-100"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span>
        <span class="min-w-0 flex-1">
          <span class="block font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $pd->title }}</span>
          @if($pd->field('alamat'))<span class="mt-0.5 line-clamp-1 block text-xs text-redup">{{ $pd->field('alamat') }}</span>@endif
        </span>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $pd->sakip_count ? 'bg-diraja-100 text-diraja-800' : 'bg-pandan text-redup' }}">{{ $pd->sakip_count }} dok</span>
      </a>
    @endforeach
  </div>
  <div data-pb-filter-empty hidden>@include(get_view('partials.empty'), ['message' => 'Perangkat daerah tidak ditemukan.'])</div>
</div>
