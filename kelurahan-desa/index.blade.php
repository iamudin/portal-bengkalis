{{-- Kelurahan & desa dikelompokkan per kecamatan. --}}
@php
  $pbKecamatan = query()->withTenant()
      ->withWhereHas('childs', fn ($q) => $q->whereType('kelurahan-desa')->published()->with('category')->orderBy('title'))
      ->whereHas('category', fn ($c) => $c->whereSlug('kecamatan'))
      ->onType('unit-kerja')->published()->orderBy('title')->get();
  $pbAll = $pbKecamatan->flatMap->childs;
  $pbKel = $pbAll->filter(fn ($d) => strcasecmp($d->category->name ?? '', 'Kelurahan') === 0)->count();
  $pbDesa = $pbAll->count() - $pbKel;
@endphp

@include(get_view('partials.page-head'), [
  'title' => 'Kelurahan & Desa',
  'subtitle' => 'Daftar kelurahan dan desa di Kabupaten Bengkalis menurut kecamatan.',
  'icon' => 'fa-house-flag',
  'crumbs' => [['Perangkat Daerah', url('unit-kerja')], ['Kelurahan & Desa', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-pb-filter>
  <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
    @foreach([['Kecamatan', $pbKecamatan->count(), 'fa-map-location-dot'], ['Kelurahan & Desa', $pbAll->count(), 'fa-house-flag'], ['Kelurahan', $pbKel, 'fa-city'], ['Desa', $pbDesa, 'fa-tree']] as $s)
      <div class="rounded-2xl border border-pandan bg-white p-4 shadow-lembut">
        <p class="flex items-center gap-2 text-sm text-redup"><i class="fa-solid {{ $s[2] }} text-diraja-500" aria-hidden="true"></i>{{ $s[0] }}</p>
        <p class="mt-1 font-display text-3xl font-bold text-selasih-900">{{ number_format($s[1], 0, ',', '.') }}</p>
      </div>
    @endforeach
  </div>

  <div class="sticky top-[5.1rem] lg:top-[5.6rem] z-20 -mx-4 my-8 border-b border-pandan bg-krem/95 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border sm:bg-white/95 sm:px-5 sm:shadow-lembut">
    <label for="pb-desa-cari" class="sr-only">Cari kelurahan atau desa</label>
    <div class="flex items-center gap-2 rounded-xl border border-pandan bg-white px-3 focus-within:border-selasih-400 focus-within:ring-2 focus-within:ring-selasih-200">
      <i class="fa-solid fa-magnifying-glass text-selasih-500" aria-hidden="true"></i>
      <input id="pb-desa-cari" type="search" placeholder="Ketik nama desa, kelurahan, atau kecamatan…" autocomplete="off" class="h-12 min-w-0 flex-1 bg-transparent outline-none placeholder:text-redup/70" data-pb-filter-input>
      <span class="shrink-0 text-sm text-redup"><span data-pb-filter-count>{{ $pbAll->count() }}</span> hasil</span>
    </div>
    <div class="scrollbar-none -mx-1 mt-3 flex gap-2 overflow-x-auto px-1" role="group" aria-label="Jenis wilayah">
      <button type="button" data-pb-filter-btn="all" aria-pressed="true" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">Semua</button>
      <button type="button" data-pb-filter-btn="kelurahan" aria-pressed="false" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">Kelurahan</button>
      <button type="button" data-pb-filter-btn="desa" aria-pressed="false" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">Desa</button>
    </div>
  </div>

  @if($pbKecamatan->count())
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
      @foreach($pbKecamatan as $kec)
        <section class="flex flex-col overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut" data-pb-filter-group>
          <header class="relative overflow-hidden bg-selasih-700 px-5 py-4 text-white">
            <div class="motif-songket-terang absolute inset-0" aria-hidden="true"></div>
            <h2 class="relative font-display text-lg font-semibold">
              <a href="{{ $kec->link }}" class="hover:underline">Kecamatan {{ \Illuminate\Support\Str::after($kec->title, 'Kecamatan ') }}</a>
            </h2>
            <p class="relative mt-0.5 text-xs text-selasih-100">{{ $kec->childs->count() }} kelurahan/desa</p>
          </header>
          <ul class="max-h-[28rem] flex-1 space-y-1 overflow-y-auto p-3">
            @foreach($kec->childs as $desa)
              @php $jenis = strtolower($desa->category->name ?? 'desa'); @endphp
              <li data-pb-filter-item data-group="{{ $jenis }}" data-text="{{ $desa->title }} {{ $kec->title }}">
                <a href="{{ $desa->link }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-selasih-50">
                  <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $jenis === 'kelurahan' ? 'bg-diraja-50 text-diraja-700' : 'bg-selasih-50 text-selasih-600' }}"><i class="fa-solid {{ $jenis === 'kelurahan' ? 'fa-city' : 'fa-house' }} text-xs" aria-hidden="true"></i></span>
                  <span class="min-w-0 flex-1">
                    <span class="block font-medium leading-snug text-tinta group-hover:text-selasih-700">{{ $desa->title }}</span>
                    <span class="block text-xs text-redup">{{ $desa->category->name ?? 'Desa' }}</span>
                  </span>
                  <i class="fa-solid fa-chevron-right text-xs text-selasih-300 group-hover:text-selasih-600" aria-hidden="true"></i>
                </a>
              </li>
            @endforeach
          </ul>
        </section>
      @endforeach
    </div>
    <div data-pb-filter-empty hidden>@include(get_view('partials.empty'), ['message' => 'Kelurahan atau desa tidak ditemukan.', 'hint' => 'Periksa ejaan atau pilih jenis "Semua".'])</div>
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada data kelurahan dan desa.'])
  @endif
</div>
