{{-- Daftar kelurahan & desa per kecamatan: kartu dengan tautan situs web, filter, navigasi kecamatan, dan peta kantor. --}}
@php
  $pbKecamatan = query()->withTenant()
      ->withWhereHas('childs', fn ($q) => $q->whereType('kelurahan-desa')->published()->with('category')
          ->withCount(['childs as pb_dir_count' => fn ($d) => $d->whereType('directory')->published()])
          ->orderBy('title'))
      ->whereHas('category', fn ($c) => $c->whereSlug('kecamatan'))
      ->onType('unit-kerja')->published()->orderBy('title')->get();

  // Siapkan data tiap desa sekali saja (jenis, situs web, koordinat kantor).
  $pbKecamatan->each(function ($kec) {
      $kec->pb_nama = \Illuminate\Support\Str::after($kec->title, 'Kecamatan ');
      $kec->childs->each(function ($d) {
          $d->pb_kel = strcasecmp($d->category->name ?? '', 'Kelurahan') === 0;
          $d->pb_web = pb_desa_web($d->field('website'));
          $d->pb_coord = pb_dir_coord($d->field('koordinat_kantor'));
      });
  });

  $pbAll = $pbKecamatan->flatMap->childs;
  $pbTotal = $pbAll->count();
  $pbKel = $pbAll->where('pb_kel', true)->count();
  $pbWebCount = $pbAll->filter(fn ($d) => $d->pb_web)->count();
  $pbWebPct = $pbTotal ? round($pbWebCount / $pbTotal * 100) : 0;

  $pbPoints = $pbKecamatan->flatMap(fn ($kec) => $kec->childs->filter(fn ($d) => $d->pb_coord)->map(fn ($d) => [
      'lat' => $d->pb_coord[0], 'lng' => $d->pb_coord[1], 'title' => $d->title, 'url' => $d->link,
      'jenis' => $d->pb_kel ? 'Kelurahan' : 'Desa', 'kec' => $kec->pb_nama,
      'web' => $d->pb_web, 'domain' => pb_desa_domain($d->pb_web),
  ]))->values();

  $pbStats = [
      ['Kecamatan', $pbKecamatan->count(), 'fa-map-location-dot', 'bg-selasih-700 text-diraja-200'],
      ['Kelurahan', $pbKel, 'fa-city', 'bg-diraja-100 text-diraja-700'],
      ['Desa', $pbTotal - $pbKel, 'fa-house-chimney', 'bg-selasih-100 text-selasih-700'],
  ];
@endphp

@include(get_view('partials.page-head'), [
  'title' => 'Kelurahan & Desa',
  'subtitle' => 'Daftar ' . number_format($pbTotal, 0, ',', '.') . ' kelurahan dan desa di Kabupaten Bengkalis beserta situs web resminya, dikelompokkan menurut kecamatan.',
  'icon' => 'fa-house-flag',
  'crumbs' => [['Perangkat Daerah', url('unit-kerja')], ['Kelurahan & Desa', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-pb-filter>

  {{-- Ringkasan angka --}}
  <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach($pbStats as [$label, $value, $icon, $tone])
      <div class="flex items-center gap-3 rounded-2xl border border-pandan bg-white p-4 shadow-lembut">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $tone }}"><i class="fa-solid {{ $icon }} text-lg" aria-hidden="true"></i></span>
        <div class="min-w-0">
          <p class="font-display text-3xl font-bold leading-none text-selasih-900">{{ number_format($value, 0, ',', '.') }}</p>
          <p class="mt-1 text-sm text-redup">{{ $label }}</p>
        </div>
      </div>
    @endforeach
    <div class="relative col-span-2 overflow-hidden rounded-2xl bg-gradient-to-br from-selasih-800 to-selasih-950 p-4 text-white shadow-lembut lg:col-span-1">
      <div class="motif-songket-terang absolute inset-0" aria-hidden="true"></div>
      <div class="relative flex items-center gap-3">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-diraja-400 text-selasih-950"><i class="fa-solid fa-globe text-lg" aria-hidden="true"></i></span>
        <div class="min-w-0">
          <p class="font-display text-3xl font-bold leading-none">{{ number_format($pbWebCount, 0, ',', '.') }}</p>
          <p class="mt-1 text-sm text-selasih-100">Punya situs web resmi</p>
        </div>
      </div>
      <div class="relative mt-3 h-1.5 overflow-hidden rounded-full bg-white/15" role="img" aria-label="{{ $pbWebPct }} persen kelurahan dan desa sudah memiliki situs web">
        <div class="h-full rounded-full bg-diraja-300" style="width: {{ max($pbWebPct, $pbWebCount ? 2 : 0) }}%"></div>
      </div>
      <p class="relative mt-1.5 text-xs text-selasih-100/80">{{ $pbWebPct }}% dari {{ number_format($pbTotal, 0, ',', '.') }} kelurahan &amp; desa</p>
    </div>
  </div>

  {{-- Peta kantor (hanya bila ada desa yang sudah punya titik koordinat) --}}
  @if($pbPoints->count())
    @include(get_view('partials.leaflet'))
    <section class="mt-8 overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut" aria-labelledby="pb-desa-peta-judul">
      <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <div>
          <h2 id="pb-desa-peta-judul" class="flex items-center gap-2 font-display text-xl font-semibold text-selasih-900"><span class="h-5 w-1.5 rounded-full bg-diraja-400"></span>Peta kantor kelurahan &amp; desa</h2>
          <p class="mt-0.5 text-sm text-redup">{{ $pbPoints->count() }} dari {{ number_format($pbTotal, 0, ',', '.') }} kantor sudah dipetakan. Klik penanda untuk melihat profil dan situs webnya.</p>
        </div>
        <ul class="flex flex-wrap gap-2 text-[13px] font-semibold">
          <li class="inline-flex items-center gap-1.5 rounded-full bg-diraja-50 px-3 py-1 text-diraja-800"><span class="h-2.5 w-2.5 rounded-full bg-diraja-600"></span>Kelurahan</li>
          <li class="inline-flex items-center gap-1.5 rounded-full bg-selasih-50 px-3 py-1 text-selasih-800"><span class="h-2.5 w-2.5 rounded-full bg-selasih-600"></span>Desa</li>
        </ul>
      </div>
      <div class="relative isolate border-t border-pandan">
        <div id="pb-desa-peta" class="pb-map h-[320px] w-full bg-selasih-50 md:h-[400px]" role="region" aria-label="Peta kantor kelurahan dan desa" data-points="{{ json_encode($pbPoints) }}"></div>
        <div data-pb-status class="absolute inset-0 z-[600] flex items-center justify-center bg-selasih-50/80 text-sm font-medium text-selasih-800"><i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat peta…</div>
      </div>
    </section>
  @endif

  {{-- Bilah pencarian & filter --}}
  <div data-pb-desa-bar class="sticky top-[5.1rem] z-20 -mx-4 my-8 border-b border-pandan bg-krem/95 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border sm:bg-white/95 sm:px-5 sm:shadow-lembut lg:top-[5.6rem]">
    <label for="pb-desa-cari" class="sr-only">Cari kelurahan atau desa</label>
    <div class="flex items-center gap-2 rounded-xl border border-pandan bg-white px-3 focus-within:border-selasih-400 focus-within:ring-2 focus-within:ring-selasih-200">
      <i class="fa-solid fa-magnifying-glass text-selasih-500" aria-hidden="true"></i>
      <input id="pb-desa-cari" type="search" placeholder="Ketik nama desa, kelurahan, kecamatan, atau alamat situs…" autocomplete="off" class="h-12 min-w-0 flex-1 bg-transparent outline-none placeholder:text-redup/70" data-pb-filter-input>
      <span class="shrink-0 text-sm text-redup" aria-live="polite"><span data-pb-filter-count>{{ $pbTotal }}</span> hasil</span>
    </div>
    <div class="scrollbar-none -mx-1 mt-3 flex gap-2 overflow-x-auto px-1" role="group" aria-label="Saring daftar">
      @foreach([['all', 'Semua', 'fa-layer-group', $pbTotal], ['kelurahan', 'Kelurahan', 'fa-city', $pbKel], ['desa', 'Desa', 'fa-house-chimney', $pbTotal - $pbKel], ['web', 'Punya situs web', 'fa-globe', $pbWebCount]] as [$key, $label, $icon, $n])
        <button type="button" data-pb-filter-btn="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}" class="group/f inline-flex shrink-0 items-center gap-2 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 transition hover:border-selasih-300 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">
          <i class="fa-solid {{ $icon }} text-xs opacity-70" aria-hidden="true"></i>{{ $label }}
          <span class="rounded-full bg-selasih-50 px-2 py-0.5 text-xs text-selasih-700 group-aria-pressed/f:bg-white/15 group-aria-pressed/f:text-white">{{ $n }}</span>
        </button>
      @endforeach
    </div>
  </div>

  @if($pbKecamatan->count())
    <div id="pb-desa-daftar" class="grid scroll-mt-[14.5rem] gap-8 lg:scroll-mt-[15rem] lg:grid-cols-[15rem_minmax(0,1fr)]">

      {{-- Navigasi kecamatan: kolom kiri di layar lebar --}}
      <nav class="hidden lg:block" aria-label="Lompat ke kecamatan">
        <div class="sticky top-[15rem] rounded-3xl border border-pandan bg-white p-3 shadow-lembut">
          <p class="px-2 pb-2 pt-1 text-xs font-semibold uppercase tracking-[0.14em] text-redup">Kecamatan</p>
          <ul class="max-h-[calc(100vh-19rem)] space-y-0.5 overflow-y-auto">
            @foreach($pbKecamatan as $kec)
              <li data-pb-kec="kec-{{ $kec->slug }}">
                <a href="#kec-{{ $kec->slug }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-[15px] font-medium text-tinta transition hover:bg-selasih-50 hover:text-selasih-800">
                  <span class="min-w-0 truncate">{{ $kec->pb_nama }}</span>
                  <span class="shrink-0 rounded-full bg-pandan px-2 py-0.5 text-xs font-semibold text-redup" data-pb-kec-n>{{ $kec->childs->count() }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </nav>

      <div class="min-w-0 space-y-12">
        {{-- Navigasi kecamatan versi ponsel/tablet --}}
        <nav class="scrollbar-none -mx-4 -mb-4 flex gap-2 overflow-x-auto px-4 lg:hidden" aria-label="Lompat ke kecamatan">
          @foreach($pbKecamatan as $kec)
            <a href="#kec-{{ $kec->slug }}" data-pb-kec="kec-{{ $kec->slug }}" class="shrink-0 rounded-full border border-pandan bg-white px-3.5 py-1.5 text-sm font-medium text-selasih-800 hover:border-selasih-300">{{ $kec->pb_nama }} <span class="text-redup" data-pb-kec-n>{{ $kec->childs->count() }}</span></a>
          @endforeach
        </nav>

        @foreach($pbKecamatan as $kec)
          @php
            $kKel = $kec->childs->where('pb_kel', true)->count();
            $kWeb = $kec->childs->filter(fn ($d) => $d->pb_web)->count();
          @endphp
          <section id="kec-{{ $kec->slug }}" class="scroll-mt-[14.5rem] lg:scroll-mt-[15rem]" data-pb-filter-group aria-labelledby="kec-{{ $kec->slug }}-judul">
            <header class="flex flex-wrap items-end justify-between gap-3 border-b border-pandan pb-3">
              <div class="flex items-center gap-3">
                <span class="relative flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-selasih-700 text-diraja-200 shadow-lembut">
                  <span class="motif-songket-terang absolute inset-0" aria-hidden="true"></span>
                  <i class="fa-solid fa-map-location-dot relative" aria-hidden="true"></i>
                </span>
                <div>
                  <h2 id="kec-{{ $kec->slug }}-judul" class="font-display text-xl font-semibold leading-tight text-selasih-900 md:text-2xl">Kecamatan {{ $kec->pb_nama }}</h2>
                  <p class="mt-0.5 text-sm text-redup">
                    @if($kKel){{ $kKel }} kelurahan · @endif{{ $kec->childs->count() - $kKel }} desa
                    @if($kWeb)<span class="text-selasih-700"> · <i class="fa-solid fa-globe text-xs" aria-hidden="true"></i> {{ $kWeb }} situs web</span>@endif
                  </p>
                </div>
              </div>
              <a href="{{ $kec->link }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-selasih-700 hover:underline">Profil kecamatan <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </header>

            <ul class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
              @foreach($kec->childs as $desa)
                @php
                  $jenis = $desa->pb_kel ? 'Kelurahan' : 'Desa';
                  $domain = pb_desa_domain($desa->pb_web);
                @endphp
                <li data-pb-filter-item data-group="{{ strtolower($jenis) }}{{ $desa->pb_web ? ' web' : '' }}" data-text="{{ $desa->title }} {{ $kec->title }} {{ $domain }}">
                  <article class="group relative flex h-full flex-col rounded-2xl border border-pandan bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-selasih-200 hover:shadow-angkat">
                    <div class="flex flex-1 items-start gap-3">
                      @if(!empty($desa->media))
                        <span class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-pandan ring-1 ring-black/5">
                          <img src="{{ $desa->thumbnail }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </span>
                      @else
                        <span class="relative flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $desa->pb_kel ? 'bg-diraja-50 text-diraja-700' : 'bg-selasih-50 text-selasih-600' }}">
                          <span class="motif-songket absolute inset-0 opacity-70" aria-hidden="true"></span>
                          <i class="fa-solid {{ $desa->pb_kel ? 'fa-city' : 'fa-house-chimney' }} relative text-lg" aria-hidden="true"></i>
                        </span>
                      @endif
                      <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                          <span class="rounded-md px-1.5 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $desa->pb_kel ? 'bg-diraja-100 text-diraja-800' : 'bg-selasih-100 text-selasih-800' }}">{{ $jenis }}</span>
                          @if($desa->pb_coord)
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-redup" title="Titik kantor tersedia di peta"><i class="fa-solid fa-location-dot text-bata-500" aria-hidden="true"></i>Peta</span>
                          @endif
                          @if($desa->pb_dir_count)
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-redup" title="{{ $desa->pb_dir_count }} lokasi direktori"><i class="fa-solid fa-store text-selasih-500" aria-hidden="true"></i>{{ $desa->pb_dir_count }} lokasi</span>
                          @endif
                        </div>
                        <h3 class="mt-1 font-display text-lg font-semibold leading-snug text-tinta">
                          <a href="{{ $desa->link }}" class="after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none group-hover:text-selasih-700">{{ $desa->title }}</a>
                        </h3>
                      </div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-between gap-2 border-t border-dashed border-pandan pt-3">
                      @if($desa->pb_web)
                        <a href="{{ $desa->pb_web }}" target="_blank" rel="noopener" class="relative z-10 inline-flex min-w-0 items-center gap-1.5 rounded-full bg-selasih-50 px-3 py-1.5 text-[13px] font-semibold text-selasih-700 ring-1 ring-selasih-100 transition hover:bg-selasih-700 hover:text-white" aria-label="Buka situs web {{ $jenis }} {{ $desa->title }} ({{ $domain }}) di tab baru">
                          <i class="fa-solid fa-globe" aria-hidden="true"></i>
                          <span class="truncate">{{ $domain }}</span>
                          <i class="fa-solid fa-arrow-up-right-from-square text-[10px] opacity-70" aria-hidden="true"></i>
                        </a>
                      @else
                        <span class="inline-flex items-center gap-1.5 text-[13px] text-redup/80"><i class="fa-solid fa-globe opacity-40" aria-hidden="true"></i>Situs web belum tersedia</span>
                      @endif
                      <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-selasih-300 transition group-hover:bg-selasih-700 group-hover:text-white" aria-hidden="true"><i class="fa-solid fa-arrow-right text-xs"></i></span>
                    </div>
                  </article>
                </li>
              @endforeach
            </ul>
          </section>
        @endforeach

        <div data-pb-filter-empty hidden>@include(get_view('partials.empty'), ['message' => 'Kelurahan atau desa tidak ditemukan.', 'hint' => 'Periksa ejaan atau pilih saringan "Semua".'])</div>
      </div>
    </div>
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada data kelurahan dan desa.'])
  @endif
</div>

<script>
(function () {
  // Navigasi kecamatan mengikuti hasil saringan, dan daftar digulir ke awal bila pengguna sudah melewatinya.
  // Dijalankan setelah penyaring bawaan (footer) selesai, karena itu memakai setTimeout 0.
  var list = document.getElementById('pb-desa-daftar');
  var box = list && list.closest('[data-pb-filter]');
  if (!box) return;
  function sync(scroll) {
    box.querySelectorAll('[data-pb-kec]').forEach(function (el) {
      var g = document.getElementById(el.getAttribute('data-pb-kec'));
      var n = g ? g.querySelectorAll('[data-pb-filter-item]:not([hidden])').length : 0;
      el.hidden = !n;
      var c = el.querySelector('[data-pb-kec-n]');
      if (c) c.textContent = n;
    });
    var bar = box.querySelector('[data-pb-desa-bar]');
    if (scroll && bar && list.getBoundingClientRect().top < bar.getBoundingClientRect().bottom) list.scrollIntoView({ behavior: 'smooth' });
  }
  box.querySelectorAll('[data-pb-filter-btn]').forEach(function (b) {
    b.addEventListener('click', function () { setTimeout(function () { sync(true); }, 0); });
  });
  var input = box.querySelector('[data-pb-filter-input]');
  if (input) input.addEventListener('input', function () { setTimeout(function () { sync(true); }, 0); });
})();
</script>

@if($pbPoints->count())
<script>
(function () {
  var el = document.getElementById('pb-desa-peta');
  if (!el) return;
  var tries = 0;
  (function wait() {
    if (window.L && window.L.markerClusterGroup) return init();
    if (++tries > 120) { var st = el.parentNode.querySelector('[data-pb-status]'); if (st) st.textContent = 'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.'; return; }
    setTimeout(wait, 100);
  })();

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function init() {
    var L = window.L, pts = [];
    try { pts = JSON.parse(el.dataset.points || '[]'); } catch (e) {}
    var map = L.map(el, { scrollWheelZoom: false, zoomControl: false });
    L.control.zoom({ position: 'topright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(map);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }).addTo(map);
    map.on('click focus', function () { map.scrollWheelZoom.enable(); });
    el.addEventListener('mouseleave', function () { map.scrollWheelZoom.disable(); });

    var cluster = L.markerClusterGroup({
      showCoverageOnHover: false, maxClusterRadius: 44, spiderfyOnMaxZoom: true,
      iconCreateFunction: function (c) { return L.divIcon({ html: '<span class="pb-cluster">' + c.getChildCount() + '</span>', className: 'pb-cluster-wrap', iconSize: [42, 42] }); }
    });
    pts.forEach(function (p) {
      var kel = p.jenis === 'Kelurahan', color = kel ? '#b37327' : '#3c6e57';
      var icon = L.divIcon({
        className: 'pb-pin-wrap',
        html: '<span class="pb-pin" style="--c:' + color + '"><i class="fa-solid ' + (kel ? 'fa-city' : 'fa-house-chimney') + '"></i></span>',
        iconSize: [32, 32], iconAnchor: [16, 39], popupAnchor: [0, -34]
      });
      var m = L.marker([p.lat, p.lng], { icon: icon, title: p.title, riseOnHover: true });
      m.bindPopup(
        '<div class="p-4"><div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + color + '">' + esc(p.jenis) + ' · Kec. ' + esc(p.kec) + '</div>' +
        '<div class="mt-1 font-display text-base font-semibold leading-snug text-selasih-900">' + esc(p.title) + '</div>' +
        (p.web ? '<a href="' + esc(p.web) + '" target="_blank" rel="noopener" class="mt-1.5 inline-flex items-center gap-1 text-[13px] font-semibold !text-selasih-700 hover:underline"><i class="fa-solid fa-globe"></i>' + esc(p.domain) + '</a>' : '') +
        '<a href="' + esc(p.url) + '" class="mt-3 block rounded-lg bg-selasih-700 px-3 py-1.5 text-center text-xs font-semibold !text-white hover:bg-selasih-800">Lihat profil</a></div>',
        { maxWidth: 260, minWidth: 210 }
      );
      cluster.addLayer(m);
    });
    map.addLayer(cluster);
    if (pts.length === 1) map.setView([pts[0].lat, pts[0].lng], 14);
    else map.fitBounds(cluster.getBounds(), { padding: [36, 36], maxZoom: 14 });
    var st = el.parentNode.querySelector('[data-pb-status]');
    if (st) st.remove();
  }
})();
</script>
@endif
