{{-- Profil kelurahan/desa: sampul (thumbnail), peta titik kantor, direktori terkait per kategori, kontak. Data: $detail. --}}
@php
  $pbKel = strcasecmp($detail->category->name ?? '', 'Kelurahan') === 0;
  $pbJenis = $pbKel ? 'Kelurahan' : 'Desa';
  $pbWarna = $pbKel ? '#b37327' : '#325948';
  $pbKec = $detail->parent;
  $pbKecNama = $pbKec ? \Illuminate\Support\Str::after($pbKec->title, 'Kecamatan ') : null;

  $pbWeb = pb_desa_web($detail->field('website'));
  $pbDomain = pb_desa_domain($pbWeb);
  $pbSurvei = pb_desa_web($detail->field('link_survei'));
  $pbAlamat = pb_desa_isi($detail->field('alamat_kantor'));
  $pbTelp = pb_desa_isi($detail->field('telp'));
  $pbEmail = pb_desa_isi($detail->field('email'));
  $pbEmail = $pbEmail && filter_var($pbEmail, FILTER_VALIDATE_EMAIL) ? $pbEmail : null;
  $pbCoord = pb_dir_coord($detail->field('koordinat_kantor'));
  $pbGmaps = $pbCoord
      ? 'https://www.google.com/maps/search/?api=1&query=' . $pbCoord[0] . ',' . $pbCoord[1]
      : 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Kantor ' . $pbJenis . ' ' . $detail->title . ($pbKecNama ? ' ' . $pbKecNama : '') . ' Bengkalis');

  $pbDms = function (float $v, string $pos, string $neg) {
      $d = abs($v);
      $deg = (int) floor($d);
      $min = (int) floor(($d - $deg) * 60);
      $sec = (($d - $deg) * 60 - $min) * 60;
      return $deg . '° ' . $min . '′ ' . number_format($sec, 1, ',', '') . '″ ' . ($v < 0 ? $neg : $pos);
  };
  $pbCoordText = $pbCoord ? number_format($pbCoord[0], 6, '.', '') . ', ' . number_format($pbCoord[1], 6, '.', '') : null;
  $pbCoordDms = $pbCoord ? [$pbDms($pbCoord[0], 'LU', 'LS'), $pbDms($pbCoord[1], 'BT', 'BB')] : null;

  // Direktori yang lokasinya (post_parent) adalah kelurahan/desa ini, dikelompokkan per kategori direktori.
  // Warna & ikon kategori dihitung dari urutan kategori yang sama dengan halaman direktori agar konsisten.
  $pbCats = collect(query()->index_category('directory'))->values();
  $pbStyles = [];
  foreach ($pbCats as $i => $c) {
      $pbStyles[$c->id] = pb_dir_style($c, $i);
  }
  $pbOther = ['color' => '#64748b', 'icon' => 'fa-location-dot'];
  $pbCatOrder = $pbCats->pluck('id')->flip();

  $pbDir = query()->withTenant()->onType('directory')->published()->where('parent_id', $detail->id)
      ->with('category')->orderBy('sort')->orderBy('title')->get()
      ->map(function ($p) use ($pbCoord, $pbStyles, $pbOther) {
          $p->pb_style = $pbStyles[$p->category_id] ?? $pbOther;
          $p->pb_coord = pb_dir_coord($p->field('koordinat'));
          $p->pb_km = ($pbCoord && $p->pb_coord) ? pb_dir_km($pbCoord, $p->pb_coord) : null;
          return $p;
      });
  $pbDirGroups = $pbDir->groupBy(fn ($p) => $p->category_id ?: 0)
      ->sortBy(fn ($items, $catId) => $pbCatOrder[$catId] ?? PHP_INT_MAX);

  $pbPoints = $pbDir->filter(fn ($p) => $p->pb_coord)->map(fn ($p) => [
      'lat' => $p->pb_coord[0], 'lng' => $p->pb_coord[1], 'title' => $p->title, 'url' => $p->link,
      'cat' => $p->category->name ?? 'Lainnya', 'color' => $p->pb_style['color'], 'icon' => $p->pb_style['icon'],
      'km' => $p->pb_km !== null ? pb_dir_jarak($p->pb_km) : null,
  ])->values();

  $pbSiblings = $pbKec
      ? $pbKec->childs()->whereType('kelurahan-desa')->published()->whereKeyNot($detail->id)->with('category')->orderBy('title')->get()
      : collect();

  $pbKontak = [
      ['Alamat kantor', $pbAlamat, 'fa-solid fa-location-dot', $pbAlamat ? $pbGmaps : null],
      ['Telepon', $pbTelp, 'fa-solid fa-phone', $pbTelp ? 'tel:' . preg_replace('/[^0-9+]/', '', $pbTelp) : null],
      ['Email', $pbEmail, 'fa-regular fa-envelope', $pbEmail ? 'mailto:' . $pbEmail : null],
      ['Situs web', $pbDomain, 'fa-solid fa-globe', $pbWeb],
  ];

  $pbFakta = [
      ['Jenis wilayah', $pbJenis, $pbKel ? 'fa-city' : 'fa-house-chimney', null],
      ['Kecamatan', $pbKecNama ?? '—', 'fa-map-location-dot', $pbKec?->link],
      ['Lokasi direktori', $pbDir->count() ? $pbDir->count() . ' tempat' : 'Belum ada', 'fa-store', $pbDir->count() ? '#direktori' : null],
      ['Titik kantor', $pbCoord ? 'Terpetakan' : 'Belum ada', 'fa-location-crosshairs', $pbCoord ? '#peta' : null],
  ];
@endphp

@include(get_view('partials.page-head'), [
  'title' => $pbJenis . ' ' . $detail->title,
  'icon' => 'fa-house-flag',
  'subtitle' => '<span class="inline-flex flex-wrap items-center gap-x-4 gap-y-1">'
      . ($pbKec ? '<a href="' . e($pbKec->link) . '" class="inline-flex items-center gap-1.5 hover:text-white"><i class="fa-solid fa-map-location-dot text-diraja-300" aria-hidden="true"></i>Kecamatan ' . e($pbKecNama) . '</a>' : '')
      . '<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-landmark text-diraja-300" aria-hidden="true"></i>Kabupaten Bengkalis</span>'
      . ($pbWeb ? '<a href="' . e($pbWeb) . '" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-white"><i class="fa-solid fa-globe text-diraja-300" aria-hidden="true"></i>' . e($pbDomain) . '</a>' : '')
      . '</span>',
  'crumbs' => array_values(array_filter([
      ['Kelurahan & Desa', url('kelurahan-desa')],
      $pbKec ? ['Kec. ' . $pbKecNama, url('kelurahan-desa') . '#kec-' . $pbKec->slug] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8" style="--c: {{ $pbWarna }}">
  <article class="min-w-0 lg:col-span-8">

    {{-- Sampul: thumbnail kantor/desa, atau latar motif bila belum ada foto --}}
    <figure class="relative isolate overflow-hidden rounded-3xl bg-selasih-900 shadow-angkat {{ !empty($detail->media) ? '' : 'min-h-56 sm:min-h-64' }}" @if(!empty($detail->media)) style="aspect-ratio: 16 / 9" @endif>
      @if(!empty($detail->media))
        <img src="{{ $detail->thumbnail }}" alt="Foto {{ $pbJenis }} {{ $detail->title }}" class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-selasih-950/85 via-selasih-950/20 to-transparent" aria-hidden="true"></div>
      @else
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-selasih-700 via-selasih-800 to-selasih-950" aria-hidden="true"></div>
        <div class="motif-melayu-terang absolute inset-0 -z-10 opacity-20" aria-hidden="true"></div>
        <div class="absolute -right-10 -top-16 -z-10 h-64 w-64 rounded-full bg-diraja-400/20 blur-3xl" aria-hidden="true"></div>
        <i class="fa-solid {{ $pbKel ? 'fa-city' : 'fa-house-chimney' }} absolute -bottom-6 right-6 -z-10 text-[9rem] text-white/[0.07] sm:text-[11rem]" aria-hidden="true"></i>
      @endif
      <figcaption class="absolute inset-x-0 bottom-0 flex flex-wrap items-end justify-between gap-4 p-5 text-white sm:p-7">
        <div class="min-w-0">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-diraja-400 px-3 py-1 text-xs font-bold uppercase tracking-wide text-selasih-950"><i class="fa-solid {{ $pbKel ? 'fa-city' : 'fa-house-chimney' }}" aria-hidden="true"></i>{{ $pbJenis }}</span>
          <p class="mt-2 font-display text-2xl font-semibold leading-tight drop-shadow sm:text-3xl">{{ $detail->title }}</p>
          <p class="mt-1 text-sm text-selasih-100/90">{{ $pbKec ? 'Kecamatan ' . $pbKecNama . ', ' : '' }}Kabupaten Bengkalis, Riau</p>
        </div>
        @if($pbWeb)
          <a href="{{ $pbWeb }}" target="_blank" rel="noopener" class="inline-flex max-w-full items-center gap-2 rounded-xl bg-white/95 px-4 py-2.5 text-sm font-semibold text-selasih-800 shadow-lembut transition hover:bg-white"><i class="fa-solid fa-globe" aria-hidden="true"></i><span class="truncate">{{ $pbDomain }}</span><i class="fa-solid fa-arrow-up-right-from-square text-xs opacity-70" aria-hidden="true"></i></a>
        @endif
      </figcaption>
    </figure>

    {{-- Fakta singkat --}}
    <dl class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
      @foreach($pbFakta as [$label, $value, $icon, $href])
        <div class="relative flex items-start gap-2.5 rounded-2xl border border-pandan bg-white p-3 shadow-lembut sm:gap-3 sm:p-3.5 {{ $href ? 'transition hover:border-selasih-200' : '' }}">
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[color-mix(in_srgb,var(--c)_12%,white)] text-[var(--c)]"><i class="fa-solid {{ $icon }} text-sm" aria-hidden="true"></i></span>
          <div class="min-w-0">
            <dt class="text-xs text-redup">{{ $label }}</dt>
            <dd class="truncate text-[15px] font-semibold leading-snug text-tinta sm:text-base">
              @if($href)<a href="{{ $href }}" class="after:absolute after:inset-0 hover:text-selasih-700">{{ $value }}</a>@else{{ $value }}@endif
            </dd>
          </div>
        </div>
      @endforeach
    </dl>

    @if($pbWeb || $pbCoord || $pbSurvei)
      <div class="mt-5 flex flex-wrap gap-3">
        @if($pbWeb)
          <a href="{{ $pbWeb }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl bg-selasih-700 px-5 text-sm font-semibold text-white hover:bg-selasih-800"><i class="fa-solid fa-globe" aria-hidden="true"></i>Kunjungi situs {{ strtolower($pbJenis) }}</a>
        @endif
        @if($pbCoord)
          <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pbCoord[0] }},{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl border border-pandan bg-white px-5 text-sm font-semibold text-selasih-800 hover:border-selasih-300"><i class="fa-solid fa-route" aria-hidden="true"></i>Petunjuk arah ke kantor</a>
        @endif
        @if($pbSurvei)
          <a href="{{ $pbSurvei }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl bg-diraja-400 px-5 text-sm font-semibold text-tinta hover:bg-diraja-300"><i class="fa-regular fa-face-smile" aria-hidden="true"></i>Isi Survei Kepuasan</a>
        @endif
      </div>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <section class="mt-10">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Profil {{ $pbJenis }} {{ $detail->title }}</h2>
        <div class="konten mt-4">{!! $detail->content !!}</div>
      </section>
    @endif

    {{-- Peta titik kantor + lokasi direktori di wilayah ini --}}
    <section id="peta" class="mt-10 scroll-mt-28">
      <div class="flex flex-wrap items-end justify-between gap-3">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Lokasi kantor {{ strtolower($pbJenis) }}</h2>
        @if($pbPoints->count())
          <a href="{{ url('directory') }}" class="text-sm font-semibold text-selasih-700 hover:underline"><i class="fa-solid fa-map-location-dot mr-1" aria-hidden="true"></i>Peta direktori lengkap</a>
        @endif
      </div>

      @if($pbCoord || $pbPoints->count())
        @include(get_view('partials.leaflet'))
        @unless($pbCoord)
          <p class="mt-3 flex items-start gap-2 rounded-2xl border border-dashed border-diraja-300 bg-diraja-50/60 px-4 py-3 text-sm text-tinta"><i class="fa-solid fa-circle-info mt-0.5 text-diraja-600" aria-hidden="true"></i><span>Titik kantor {{ strtolower($pbJenis) }} belum tersedia. Peta menampilkan lokasi direktori di {{ $detail->title }}.</span></p>
        @endunless
        <div class="mt-4 overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
          <div class="relative isolate">
            <div id="pb-desa-detail" class="pb-map h-[340px] w-full bg-selasih-50 md:h-[420px]" role="region" aria-label="Peta lokasi {{ $pbJenis }} {{ $detail->title }}"
                 @if($pbCoord) data-lat="{{ $pbCoord[0] }}" data-lng="{{ $pbCoord[1] }}" @endif
                 data-title="Kantor {{ $pbJenis }} {{ $detail->title }}" data-jenis="{{ $pbJenis }}" data-color="{{ $pbWarna }}"
                 data-alamat="{{ $pbAlamat ?: ($pbKec ? 'Kecamatan ' . $pbKecNama : '') }}" data-points="{{ json_encode($pbPoints) }}"></div>
            <div class="absolute left-3 top-3 z-[500] flex rounded-xl bg-white/95 p-1 text-[13px] font-semibold shadow-lembut ring-1 ring-black/5" role="group" aria-label="Jenis peta">
              <button type="button" data-pb-basemap="peta" aria-pressed="true" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-map mr-1" aria-hidden="true"></i>Peta</button>
              <button type="button" data-pb-basemap="satelit" aria-pressed="false" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-satellite mr-1" aria-hidden="true"></i>Satelit</button>
            </div>
            @if($pbCoord && $pbPoints->count())
              <label class="absolute bottom-3 left-3 z-[500] inline-flex cursor-pointer items-center gap-2 rounded-xl bg-white/95 px-3 py-1.5 text-[13px] font-semibold text-selasih-800 shadow-lembut ring-1 ring-black/5">
                <input type="checkbox" data-pb-sekitar checked class="h-4 w-4 accent-selasih-700"> Tampilkan {{ $pbPoints->count() }} lokasi direktori
              </label>
            @endif
            <div data-pb-status class="absolute inset-0 z-[600] flex items-center justify-center bg-selasih-50/80 text-sm font-medium text-selasih-800"><i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat peta…</div>
          </div>

          @if($pbCoord)
            <div class="grid gap-4 border-t border-pandan p-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center sm:p-5">
              <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
                <div>
                  <dt class="text-xs font-semibold uppercase tracking-wide text-redup">Desimal (lintang, bujur)</dt>
                  <dd class="mt-0.5 font-mono text-[15px] text-selasih-900">{{ $pbCoordText }}</dd>
                </div>
                <div>
                  <dt class="text-xs font-semibold uppercase tracking-wide text-redup">Derajat-menit-detik</dt>
                  <dd class="mt-0.5 font-mono text-[15px] text-selasih-900"><span class="block">{{ $pbCoordDms[0] }}</span><span class="block">{{ $pbCoordDms[1] }}</span></dd>
                </div>
              </dl>
              <button type="button" data-pb-salin="{{ $pbCoordText }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-pandan px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50"><i class="fa-solid fa-copy" aria-hidden="true"></i>Salin koordinat</button>
            </div>
            <div class="grid gap-2 border-t border-pandan bg-krem/60 p-4 sm:grid-cols-2 sm:p-5">
              <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pbCoord[0] }},{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl bg-selasih-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-selasih-800"><i class="fa-solid fa-route" aria-hidden="true"></i>Petunjuk arah</a>
              <a href="https://www.openstreetmap.org/?mlat={{ $pbCoord[0] }}&mlon={{ $pbCoord[1] }}#map=17/{{ $pbCoord[0] }}/{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl border border-pandan bg-white px-4 py-2.5 text-sm font-semibold text-selasih-800 hover:border-selasih-300"><i class="fa-solid fa-map" aria-hidden="true"></i>Buka di OpenStreetMap</a>
            </div>
          @endif
        </div>
      @else
        <div class="mt-4 flex items-start gap-3 rounded-2xl border border-dashed border-diraja-300 bg-diraja-50/60 px-5 py-4">
          <i class="fa-solid fa-circle-info mt-0.5 text-diraja-600" aria-hidden="true"></i>
          <div class="text-sm text-tinta">
            <p class="font-semibold">Titik koordinat kantor {{ strtolower($pbJenis) }} ini belum tersedia.</p>
            <a href="{{ $pbGmaps }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 font-semibold text-selasih-700 hover:underline">Cari di Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
          </div>
        </div>
      @endif
    </section>

    {{-- Direktori terkait, dikelompokkan per kategori --}}
    <section id="direktori" class="mt-12 scroll-mt-28" @if($pbDir->count()) data-pb-filter @endif>
      <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
          <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Direktori di {{ $detail->title }}</h2>
          <p class="mt-1 text-sm text-redup">Tempat wisata, pendidikan, kesehatan, dan fasilitas lain yang berada di {{ strtolower($pbJenis) }} ini.</p>
        </div>
        <a href="{{ url('directory') }}" class="text-sm font-semibold text-selasih-700 hover:underline">Semua direktori <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
      </div>

      @if($pbDir->count())
        @if($pbDirGroups->count() > 1)
          <div class="scrollbar-none -mx-1 mt-5 flex gap-2 overflow-x-auto px-1 pb-1" role="group" aria-label="Saring kategori direktori">
            <button type="button" data-pb-filter-btn="all" aria-pressed="true" class="inline-flex shrink-0 items-center gap-2 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 transition hover:border-selasih-300 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">Semua <span class="text-xs opacity-75">{{ $pbDir->count() }}</span></button>
            @foreach($pbDirGroups as $catId => $items)
              @php $st = $items->first()->pb_style; @endphp
              <button type="button" data-pb-filter-btn="kat-{{ $catId }}" aria-pressed="false" class="inline-flex shrink-0 items-center gap-2 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 transition hover:border-[var(--k)] aria-pressed:border-[var(--k)] aria-pressed:bg-[var(--k)] aria-pressed:text-white" style="--k: {{ $st['color'] }}">
                <i class="fa-solid {{ $st['icon'] }} text-xs" aria-hidden="true"></i>{{ $items->first()->category->name ?? 'Lainnya' }} <span class="text-xs opacity-75">{{ $items->count() }}</span>
              </button>
            @endforeach
          </div>
        @endif

        <div class="mt-6 space-y-7">
          @foreach($pbDirGroups as $catId => $items)
            @php
              $st = $items->first()->pb_style;
              $cat = $items->first()->category;
            @endphp
            <div data-pb-filter-group style="--k: {{ $st['color'] }}">
              <h3 class="flex items-center gap-2.5 text-lg font-semibold text-tinta">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[color-mix(in_srgb,var(--k)_14%,white)] text-sm text-[var(--k)]"><i class="fa-solid {{ $st['icon'] }}" aria-hidden="true"></i></span>
                {{ $cat->name ?? 'Lainnya' }}
                <span class="rounded-full bg-pandan px-2 py-0.5 text-xs font-semibold text-redup">{{ $items->count() }}</span>
                @if($cat)
                  <a href="{{ url($cat->url) }}" class="ml-auto text-xs font-semibold text-selasih-700 hover:underline">Lihat kategori</a>
                @endif
              </h3>
              <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                @foreach($items as $p)
                  @php
                    $alamat = pb_desa_isi($p->field('alamat'));
                    $jam = pb_desa_isi($p->field('jam_operasional'));
                  @endphp
                  <li data-pb-filter-item data-group="kat-{{ $catId }}">
                    <article class="group relative flex h-full items-stretch gap-4 rounded-2xl border border-pandan bg-white p-3 transition duration-200 hover:-translate-y-0.5 hover:border-[color-mix(in_srgb,var(--k)_35%,white)] hover:shadow-angkat">
                      <div class="relative w-24 shrink-0 self-start overflow-hidden rounded-xl bg-[color-mix(in_srgb,var(--k)_10%,white)] sm:w-28" style="aspect-ratio: 1 / 1">
                        @if(!empty($p->media))
                          <img src="{{ $p->thumbnail }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                          <div class="motif-songket absolute inset-0 opacity-70" aria-hidden="true"></div>
                          <i class="fa-solid {{ $st['icon'] }} absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-3xl text-[var(--k)] opacity-45 transition duration-300 group-hover:scale-110" aria-hidden="true"></i>
                        @endif
                      </div>
                      <div class="flex min-w-0 flex-1 flex-col py-0.5">
                        <h4 class="font-display text-[17px] font-semibold leading-snug text-tinta group-hover:text-selasih-700">
                          <a href="{{ $p->link }}" class="after:absolute after:inset-0 after:rounded-2xl">{{ $p->title }}</a>
                        </h4>
                        @if($alamat)
                          <p class="mt-1 flex items-start gap-1.5 text-[13px] text-redup"><i class="fa-solid fa-location-dot mt-[3px] text-[11px] text-[var(--k)]" aria-hidden="true"></i><span class="line-clamp-2">{{ $alamat }}</span></p>
                        @endif
                        @if($jam)
                          <p class="mt-0.5 flex items-start gap-1.5 text-[13px] text-redup"><i class="fa-regular fa-clock mt-[3px] text-[11px] text-[var(--k)]" aria-hidden="true"></i><span class="line-clamp-1">{{ $jam }}</span></p>
                        @endif
                        <div class="mt-auto flex items-center justify-between gap-2 pt-2">
                          @if($p->pb_km !== null)
                            <span class="inline-flex items-center gap-1 rounded-full bg-[color-mix(in_srgb,var(--k)_12%,white)] px-2 py-0.5 text-[11px] font-bold text-[var(--k)]" title="Jarak garis lurus dari kantor {{ strtolower($pbJenis) }}"><i class="fa-solid fa-route" aria-hidden="true"></i>{{ pb_dir_jarak($p->pb_km) }} dari kantor</span>
                          @else
                            <span></span>
                          @endif
                          <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-selasih-300 transition group-hover:bg-selasih-700 group-hover:text-white" aria-hidden="true"><i class="fa-solid fa-arrow-right text-[11px]"></i></span>
                        </div>
                      </div>
                    </article>
                  </li>
                @endforeach
              </ul>
            </div>
          @endforeach
        </div>
      @else
        <div class="mt-5">@include(get_view('partials.empty'), ['message' => 'Belum ada lokasi direktori yang terhubung ke ' . $detail->title . '.', 'hint' => 'Lokasi direktori dikaitkan melalui isian "Lokasi" pada data direktori.'])</div>
      @endif
    </section>

    @if($pbWeb)
      <details class="group mt-12 overflow-hidden rounded-3xl border border-pandan bg-white">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-semibold text-selasih-900 hover:bg-selasih-50">
          <span><i class="fa-regular fa-window-maximize mr-2 text-selasih-500" aria-hidden="true"></i>Pratinjau situs {{ $pbDomain }}</span>
          <i class="fa-solid fa-chevron-down text-sm transition group-open:rotate-180" aria-hidden="true"></i>
        </summary>
        <iframe src="{{ $pbWeb }}" title="Pratinjau situs {{ $detail->title }}" loading="lazy" class="h-[32rem] w-full border-t border-pandan"></iframe>
        <p class="border-t border-pandan px-5 py-3 text-xs text-redup">Pratinjau kosong? Sebagian situs menolak ditampilkan di halaman lain. <a href="{{ $pbWeb }}" target="_blank" rel="noopener" class="font-semibold text-selasih-700 hover:underline">Buka situsnya langsung</a>.</p>
      </details>
    @endif

    <div class="mt-10 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>

  <aside class="lg:col-span-4">
    <div class="space-y-6 lg:sticky lg:top-[calc(var(--pb-head-h)+1.5rem)]">
      {{-- Kontak kantor --}}
      <div class="overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
        <div class="relative overflow-hidden bg-gradient-to-br from-selasih-900 to-selasih-700 px-5 py-4 text-white">
          <div class="motif-melayu-terang absolute inset-0 opacity-10" aria-hidden="true"></div>
          <p class="relative text-xs font-semibold uppercase tracking-[0.16em] text-diraja-200">Kantor {{ $pbJenis }}</p>
          <p class="relative mt-1 font-display text-lg font-semibold leading-snug">{{ $detail->title }}</p>
        </div>
        <dl class="divide-y divide-pandan">
          @foreach($pbKontak as [$label, $value, $icon, $href])
            <div class="flex items-start gap-3 px-5 py-3.5">
              <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-selasih-50 text-sm text-selasih-600"><i class="{{ $icon }}" aria-hidden="true"></i></span>
              <div class="min-w-0">
                <dt class="text-xs text-redup">{{ $label }}</dt>
                <dd class="break-words text-[15px] font-semibold text-tinta">
                  @if(!$value)
                    <span class="font-normal text-redup">Belum tersedia</span>
                  @elseif($href)
                    <a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="hover:text-selasih-700 hover:underline">{{ $value }}</a>
                  @else
                    {{ $value }}
                  @endif
                </dd>
              </div>
            </div>
          @endforeach
        </dl>
        @if($pbWeb || $pbCoord)
          <div class="grid gap-2 border-t border-pandan p-4">
            @if($pbWeb)
              <a href="{{ $pbWeb }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-xl bg-selasih-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-selasih-800"><i class="fa-solid fa-globe" aria-hidden="true"></i>Buka situs web</a>
            @endif
            @if($pbCoord)
              <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pbCoord[0] }},{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-xl bg-diraja-400 px-4 py-2.5 text-sm font-bold text-selasih-950 hover:bg-diraja-300"><i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i>Navigasi ke kantor</a>
            @endif
          </div>
        @endif
      </div>

      {{-- Kelurahan/desa lain di kecamatan yang sama --}}
      @if($pbSiblings->count())
        <div class="rounded-3xl border border-pandan bg-white p-5 shadow-lembut">
          <p class="flex items-center gap-2 font-display text-lg font-semibold text-selasih-900"><i class="fa-solid fa-map-location-dot text-diraja-500" aria-hidden="true"></i>Lainnya di Kec. {{ $pbKecNama }}</p>
          <ul class="-mx-2 mt-3 max-h-80 space-y-0.5 overflow-y-auto">
            @foreach($pbSiblings as $s)
              @php
                $sKel = strcasecmp($s->category->name ?? '', 'Kelurahan') === 0;
                $sWeb = pb_desa_web($s->field('website'));
              @endphp
              <li>
                <a href="{{ $s->link }}" class="flex items-center gap-2.5 rounded-xl px-2 py-2 text-[15px] font-medium text-tinta hover:bg-selasih-50 hover:text-selasih-700">
                  <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs {{ $sKel ? 'bg-diraja-50 text-diraja-700' : 'bg-selasih-50 text-selasih-600' }}"><i class="fa-solid {{ $sKel ? 'fa-city' : 'fa-house-chimney' }}" aria-hidden="true"></i></span>
                  <span class="min-w-0 flex-1 truncate">{{ $s->title }}</span>
                  @if($sWeb)<i class="fa-solid fa-globe text-xs text-selasih-400" title="Punya situs web" aria-label="Punya situs web"></i>@endif
                </a>
              </li>
            @endforeach
          </ul>
          <a href="{{ url('kelurahan-desa') }}#kec-{{ $pbKec->slug }}" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-selasih-700 hover:underline">Semua di Kec. {{ $pbKecNama }} <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
        </div>
      @endif
    </div>
  </aside>
</div>

<script>
(function () {
  document.querySelectorAll('[data-pb-salin]').forEach(function (b) {
    b.addEventListener('click', function () {
      var text = b.getAttribute('data-pb-salin');
      var done = function () { var t = b.innerHTML; b.innerHTML = '<i class="fa-solid fa-check"></i>Tersalin'; setTimeout(function () { b.innerHTML = t; }, 1500); };
      if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); return; }
      var ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      ta.remove();
    });
  });

  var el = document.getElementById('pb-desa-detail');
  if (!el) return;
  var tries = 0;
  (function wait() {
    if (window.L) return init();
    if (++tries > 120) { el.parentNode.querySelector('[data-pb-status]').textContent = 'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.'; return; }
    setTimeout(wait, 100);
  })();

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function pin(color, icon, small) {
    var s = small ? 28 : 42;
    return L.divIcon({
      className: 'pb-pin-wrap' + (small ? '' : ' is-active'),
      html: '<span class="pb-pin' + (small ? ' pb-pin--kecil' : '') + '" style="--c:' + esc(color) + '"><i class="fa-solid ' + esc(icon) + '"></i></span>',
      iconSize: [s, s], iconAnchor: [s / 2, Math.round(s / 2 + s * 0.71)], popupAnchor: [0, -Math.round(s * 1.05)]
    });
  }

  function init() {
    var L = window.L, wrap = el.parentNode;
    var hasHere = el.dataset.lat !== undefined;
    var here = hasHere ? [+el.dataset.lat, +el.dataset.lng] : null;
    var pts = [];
    try { pts = JSON.parse(el.dataset.points || '[]'); } catch (e) {}

    var map = L.map(el, { scrollWheelZoom: false, zoomControl: false });
    L.control.zoom({ position: 'topright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(map);
    L.control.scale({ imperial: false, position: 'bottomright' }).addTo(map);
    var bases = {
      peta: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }),
      satelit: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics' })
    };
    var base = bases.peta.addTo(map);
    map.on('click focus', function () { map.scrollWheelZoom.enable(); });
    el.addEventListener('mouseleave', function () { map.scrollWheelZoom.disable(); });

    if (hasHere) {
      var main = L.marker(here, { icon: pin(el.dataset.color, 'fa-landmark', false), title: el.dataset.title, zIndexOffset: 1000 }).addTo(map);
      main.bindPopup(
        '<div class="p-4"><div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + esc(el.dataset.color) + '">Kantor ' + esc(el.dataset.jenis) + '</div>' +
        '<div class="mt-1 font-display text-base font-semibold leading-snug text-selasih-900">' + esc(el.dataset.title) + '</div>' +
        (el.dataset.alamat ? '<div class="mt-1 text-[13px] text-redup">' + esc(el.dataset.alamat) + '</div>' : '') +
        '<div class="mt-1 font-mono text-[11px] text-redup">' + here[0].toFixed(5) + ', ' + here[1].toFixed(5) + '</div></div>',
        { maxWidth: 260, minWidth: 220 }
      );
    }

    var dir = L.layerGroup();
    pts.forEach(function (p) {
      var m = L.marker([p.lat, p.lng], { icon: pin(p.color, p.icon, true), title: p.title, riseOnHover: true });
      m.bindPopup(
        '<div class="p-3.5"><div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + esc(p.color) + '"><i class="fa-solid ' + esc(p.icon) + ' mr-1"></i>' + esc(p.cat) + '</div>' +
        '<div class="mt-1 font-semibold leading-snug text-selasih-900">' + esc(p.title) + '</div>' +
        (p.km ? '<div class="mt-0.5 text-xs text-redup">' + esc(p.km) + ' dari kantor</div>' : '') +
        '<a href="' + esc(p.url) + '" class="mt-2.5 block rounded-lg bg-selasih-700 px-3 py-1.5 text-center text-xs font-semibold !text-white hover:bg-selasih-800">Lihat detail</a></div>',
        { maxWidth: 240, minWidth: 200 }
      );
      dir.addLayer(m);
    });
    if (pts.length) dir.addTo(map);

    function fitAll() {
      var all = (hasHere ? [here] : []).concat(pts.map(function (p) { return [p.lat, p.lng]; }));
      if (all.length > 1) map.fitBounds(L.latLngBounds(all), { padding: [48, 48], maxZoom: 16 });
      else map.setView(all[0], 16);
    }
    fitAll();

    var toggle = wrap.querySelector('[data-pb-sekitar]');
    if (toggle) toggle.addEventListener('change', function (e) {
      if (e.target.checked) { dir.addTo(map); fitAll(); }
      else { map.removeLayer(dir); map.flyTo(here, 16, { duration: 0.6 }); }
    });
    wrap.querySelectorAll('[data-pb-basemap]').forEach(function (b) {
      b.addEventListener('click', function () {
        var key = b.getAttribute('data-pb-basemap');
        if (bases[key] === base) return;
        map.removeLayer(base); base = bases[key].addTo(map); base.bringToBack();
        wrap.querySelectorAll('[data-pb-basemap]').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
      });
    });
    wrap.querySelector('[data-pb-status]').remove();
  }
})();
</script>
