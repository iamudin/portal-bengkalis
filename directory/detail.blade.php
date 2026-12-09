{{-- Detail direktori: info ringkas, peta titik lokasi + sekitar, koordinat (desimal & DMS), kontak, lokasi terdekat. Data: $detail. --}}
@php
  $pbModule = get_module('directory');
  $pbAll = collect(query()->index('directory'));
  $pbCats = collect(query()->index_category('directory'))->values();
  $pbStyles = [];
  foreach ($pbCats as $i => $c) {
      $pbStyles[$c->id] = pb_dir_style($c, $i);
  }
  $pbOther = ['color' => '#64748b', 'icon' => 'fa-location-dot'];
  $pbStyle = $pbStyles[$detail->category_id] ?? $pbOther;
  $pbCatName = $detail->category->name ?? 'Lainnya';

  $pbCoord = pb_dir_coord($detail->field('koordinat'));
  $pbLokasi = pb_dir_lokasi($detail->parent);
  $pbAlamat = trim((string) $detail->field('alamat'));
  $pbJam = trim((string) $detail->field('jam_operasional'));
  $pbTarif = trim((string) $detail->field('tarif'));
  $pbFasilitas = array_values(array_filter(array_map('trim', preg_split('/[,\n;]+/', (string) $detail->field('fasilitas')))));

  $pbDms = function (float $v, string $pos, string $neg) {
      $d = abs($v);
      $deg = (int) floor($d);
      $min = (int) floor(($d - $deg) * 60);
      $sec = (($d - $deg) * 60 - $min) * 60;
      return $deg . '° ' . $min . '′ ' . number_format($sec, 1, ',', '') . '″ ' . ($v < 0 ? $neg : $pos);
  };
  $pbCoordText = $pbCoord ? number_format($pbCoord[0], 6, '.', '') . ', ' . number_format($pbCoord[1], 6, '.', '') : null;
  $pbCoordDms = $pbCoord ? [$pbDms($pbCoord[0], 'LU', 'LS'), $pbDms($pbCoord[1], 'BT', 'BB')] : null;

  // Lokasi lain yang punya koordinat: untuk pin kecil di peta & daftar terdekat.
  $pbOthers = $pbAll->filter(fn ($p) => $p->id != $detail->id)->map(function ($p) use ($pbCoord, $pbStyles, $pbOther) {
      $c = pb_dir_coord($p->field('koordinat'));
      return $c ? (object) ['post' => $p, 'coord' => $c, 'km' => $pbCoord ? pb_dir_km($pbCoord, $c) : null, 'style' => $pbStyles[$p->category_id] ?? $pbOther] : null;
  })->filter()->sortBy('km')->values();
  $pbNear = $pbCoord ? $pbOthers->take(6) : collect();
  $pbPoints = $pbOthers->map(fn ($o) => [
      'lat' => $o->coord[0], 'lng' => $o->coord[1], 'title' => $o->post->title, 'url' => $o->post->link,
      'cat' => $o->post->category->name ?? 'Lainnya', 'color' => $o->style['color'], 'icon' => $o->style['icon'],
      'km' => $o->km !== null ? pb_dir_jarak($o->km) : null,
  ])->values();
  $pbSame = $pbAll->filter(fn ($p) => $p->category_id == $detail->category_id && $p->id != $detail->id)->take(5);

  $pbTelp = trim((string) $detail->field('telp'));
  $pbEmail = trim((string) $detail->field('email'));
  $pbWeb = pb_dir_link($detail->field('website'));
  $pbKontak = array_filter([
      ['Alamat', $pbAlamat, 'fa-solid fa-location-dot', $pbCoord ? 'https://www.google.com/maps/search/?api=1&query=' . $pbCoord[0] . ',' . $pbCoord[1] : ($pbAlamat ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($detail->title . ' ' . $pbAlamat) : null)],
      ['Telepon', $pbTelp, 'fa-solid fa-phone', $pbTelp ? 'tel:' . preg_replace('/[^0-9+]/', '', $pbTelp) : null],
      ['Email', $pbEmail, 'fa-regular fa-envelope', $pbEmail ? 'mailto:' . $pbEmail : null],
      ['Situs web', $pbWeb ? preg_replace('~^https?://(www\.)?~', '', rtrim($pbWeb, '/')) : null, 'fa-solid fa-globe', $pbWeb],
  ], fn ($r) => !empty($r[1]));
  $pbSosial = array_filter([
      ['Instagram', pb_dir_link($detail->field('instagram'), 'https://instagram.com/'), 'fa-brands fa-instagram', '#c13584'],
      ['Facebook', pb_dir_link($detail->field('facebook'), 'https://facebook.com/'), 'fa-brands fa-facebook-f', '#1877f2'],
      ['YouTube', pb_dir_link($detail->field('youtube'), 'https://youtube.com/@'), 'fa-brands fa-youtube', '#ff0000'],
  ], fn ($r) => !empty($r[1]));

  $pbFacts = array_filter([
      ['Kategori', $pbCatName, 'fa-solid ' . $pbStyle['icon']],
      ['Lokasi', $pbLokasi, 'fa-solid fa-map-pin'],
      ['Jam operasional', $pbJam, 'fa-regular fa-clock'],
      ['Tarif / biaya', $pbTarif, 'fa-solid fa-ticket'],
  ], fn ($r) => !empty($r[1]));
@endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'icon' => $pbStyle['icon'],
  'subtitle' => '<span class="inline-flex flex-wrap items-center gap-x-3 gap-y-1"><span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full" style="background:' . e($pbStyle['color']) . '"></span>' . e($pbCatName) . '</span>'
      . ($pbLokasi ? '<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-diraja-300" aria-hidden="true"></i>' . e($pbLokasi) . '</span>' : '')
      . ($pbCoord ? '<a href="#peta" class="inline-flex items-center gap-1.5 hover:text-white"><i class="fa-solid fa-crosshairs text-diraja-300" aria-hidden="true"></i><span class="font-mono text-sm">' . number_format($pbCoord[0], 4) . ', ' . number_format($pbCoord[1], 4) . '</span></a>' : '')
      . '</span>',
  'crumbs' => array_values(array_filter([
      [$pbModule->title ?? 'Direktori', url('directory')],
      $detail->category ? [$detail->category->name, url($detail->category->url)] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8" style="--c: {{ $pbStyle['color'] }}">
  <article class="min-w-0 lg:col-span-8">
    @if(!empty($detail->media))
      <figure class="relative overflow-hidden rounded-3xl bg-pandan shadow-lembut" style="aspect-ratio: 16 / 9">
        <img src="{{ $detail->thumbnail }}" alt="{{ $detail->title }}" class="absolute inset-0 h-full w-full object-cover">
        <figcaption class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-1.5 text-xs font-semibold text-[var(--c)] shadow-lembut"><i class="fa-solid {{ $pbStyle['icon'] }}" aria-hidden="true"></i>{{ $pbCatName }}</figcaption>
      </figure>
    @endif

    @if(count($pbFacts))
      <dl class="{{ empty($detail->media) ? '' : 'mt-6' }} grid gap-3 sm:grid-cols-2">
        @foreach($pbFacts as [$label, $value, $icon])
          <div class="flex items-start gap-3 rounded-2xl border border-pandan bg-white px-4 py-3.5 shadow-lembut">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[color-mix(in_srgb,var(--c)_12%,white)] text-[var(--c)]"><i class="{{ $icon }}" aria-hidden="true"></i></span>
            <div class="min-w-0">
              <dt class="text-xs text-redup">{{ $label }}</dt>
              <dd class="font-semibold leading-snug text-tinta">{{ $value }}</dd>
            </div>
          </div>
        @endforeach
      </dl>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <section class="mt-10">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Tentang {{ $detail->title }}</h2>
        <div class="konten mt-4">{!! $detail->content !!}</div>
      </section>
    @endif

    @if(count($pbFasilitas))
      <section class="mt-10">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Fasilitas</h2>
        <ul class="mt-4 flex flex-wrap gap-2">
          @foreach($pbFasilitas as $f)
            <li class="inline-flex items-center gap-2 rounded-full border border-pandan bg-white px-3.5 py-1.5 text-sm font-medium text-tinta"><i class="fa-solid fa-circle-check text-selasih-500" aria-hidden="true"></i>{{ $f }}</li>
          @endforeach
        </ul>
      </section>
    @endif

    <section id="peta" class="mt-10 scroll-mt-28">
      <div class="flex flex-wrap items-end justify-between gap-3">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Lokasi di peta</h2>
        @if($pbCoord)
          <a href="{{ url('directory') }}?fokus={{ $detail->id }}" class="text-sm font-semibold text-selasih-700 hover:underline"><i class="fa-solid fa-map-location-dot mr-1" aria-hidden="true"></i>Lihat di peta direktori</a>
        @endif
      </div>

      @if($pbCoord)
        @include(get_view('partials.leaflet'))
        <div class="mt-4 overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
          <div class="relative isolate">
            <div id="pb-dir-detail" class="pb-map h-[340px] w-full bg-selasih-50 md:h-[420px]" role="region" aria-label="Peta lokasi {{ $detail->title }}"
                 data-lat="{{ $pbCoord[0] }}" data-lng="{{ $pbCoord[1] }}" data-title="{{ $detail->title }}" data-cat="{{ $pbCatName }}"
                 data-color="{{ $pbStyle['color'] }}" data-icon="{{ $pbStyle['icon'] }}" data-alamat="{{ $pbLokasi ?: $pbAlamat }}"
                 data-points="{{ json_encode($pbPoints) }}"></div>
            <div class="absolute left-3 top-3 z-[500] flex rounded-xl bg-white/95 p-1 text-[13px] font-semibold shadow-lembut ring-1 ring-black/5" role="group" aria-label="Jenis peta">
              <button type="button" data-pb-basemap="peta" aria-pressed="true" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-map mr-1" aria-hidden="true"></i>Peta</button>
              <button type="button" data-pb-basemap="satelit" aria-pressed="false" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-satellite mr-1" aria-hidden="true"></i>Satelit</button>
            </div>
            <label class="absolute bottom-3 left-3 z-[500] inline-flex cursor-pointer items-center gap-2 rounded-xl bg-white/95 px-3 py-1.5 text-[13px] font-semibold text-selasih-800 shadow-lembut ring-1 ring-black/5">
              <input type="checkbox" data-pb-sekitar class="h-4 w-4 accent-selasih-700"> Tampilkan lokasi sekitar
            </label>
            <div data-pb-status class="absolute inset-0 z-[600] flex items-center justify-center bg-selasih-50/80 text-sm font-medium text-selasih-800"><i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat peta…</div>
          </div>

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
            <button type="button" data-pb-copy="{{ $pbCoordText }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-pandan px-4 py-2 text-sm font-semibold text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50"><i class="fa-solid fa-copy" aria-hidden="true"></i>Salin koordinat</button>
          </div>
          <div class="grid gap-2 border-t border-pandan bg-krem/60 p-4 sm:grid-cols-2 sm:p-5">
            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pbCoord[0] }},{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl bg-selasih-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-selasih-800"><i class="fa-solid fa-route" aria-hidden="true"></i>Petunjuk arah</a>
            <a href="https://www.openstreetmap.org/?mlat={{ $pbCoord[0] }}&mlon={{ $pbCoord[1] }}#map=17/{{ $pbCoord[0] }}/{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl border border-pandan bg-white px-4 py-2.5 text-sm font-semibold text-selasih-800 hover:border-selasih-300"><i class="fa-solid fa-map" aria-hidden="true"></i>Buka di OpenStreetMap</a>
          </div>
        </div>
      @else
        <div class="mt-4 flex items-start gap-3 rounded-2xl border border-dashed border-diraja-300 bg-diraja-50/60 px-5 py-4">
          <i class="fa-solid fa-circle-info mt-0.5 text-diraja-600" aria-hidden="true"></i>
          <div class="text-sm text-tinta">
            <p class="font-semibold">Titik koordinat lokasi ini belum tersedia.</p>
            @if($pbAlamat)
              <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($detail->title . ' ' . $pbAlamat) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 font-semibold text-selasih-700 hover:underline">Cari alamatnya di Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
            @endif
          </div>
        </div>
      @endif
    </section>

    @if($pbNear->count())
      <section class="mt-10">
        <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900"><span class="h-6 w-1.5 rounded-full bg-diraja-400"></span>Lokasi terdekat</h2>
        <p class="mt-1 text-sm text-redup">Jarak garis lurus dari {{ $detail->title }}.</p>
        <ol class="mt-4 grid gap-3 sm:grid-cols-2">
          @foreach($pbNear as $n)
            <li>
              <a href="{{ $n->post->link }}" class="group flex items-center gap-3 rounded-2xl border border-pandan bg-white p-3 transition hover:border-selasih-200 hover:shadow-lembut" style="--n: {{ $n->style['color'] }}">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[color-mix(in_srgb,var(--n)_14%,white)] text-[var(--n)]"><i class="fa-solid {{ $n->style['icon'] }}" aria-hidden="true"></i></span>
                <span class="min-w-0 flex-1">
                  <span class="block truncate font-semibold text-tinta group-hover:text-selasih-700">{{ $n->post->title }}</span>
                  <span class="block truncate text-xs text-redup">{{ $n->post->category->name ?? 'Lainnya' }}</span>
                </span>
                <span class="shrink-0 rounded-full bg-selasih-50 px-2.5 py-1 text-xs font-bold text-selasih-800">{{ pb_dir_jarak($n->km) }}</span>
              </a>
            </li>
          @endforeach
        </ol>
      </section>
    @endif

    <div class="mt-10 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>

  <aside class="lg:col-span-4">
    <div class="space-y-6 lg:sticky lg:top-[calc(var(--pb-head-h)+1.5rem)]">
      <div class="overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
        <div class="relative overflow-hidden bg-gradient-to-br from-selasih-900 to-selasih-700 px-5 py-4 text-white">
          <div class="motif-melayu-terang absolute inset-0 opacity-10" aria-hidden="true"></div>
          <p class="relative text-xs font-semibold uppercase tracking-[0.16em] text-diraja-200">Informasi kontak</p>
          <p class="relative mt-1 font-display text-lg font-semibold leading-snug">{{ $detail->title }}</p>
        </div>
        @if(count($pbKontak))
          <dl class="divide-y divide-pandan">
            @foreach($pbKontak as [$label, $value, $icon, $href])
              <div class="flex items-start gap-3 px-5 py-3.5">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-selasih-50 text-sm text-selasih-600"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                <div class="min-w-0">
                  <dt class="text-xs text-redup">{{ $label }}</dt>
                  <dd class="break-words text-[15px] font-semibold text-tinta">
                    @if($href)<a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="hover:text-selasih-700 hover:underline">{{ $value }}</a>@else{{ $value }}@endif
                  </dd>
                </div>
              </div>
            @endforeach
          </dl>
        @else
          <p class="px-5 py-4 text-sm text-redup">Belum ada informasi kontak.</p>
        @endif
        @if(count($pbSosial))
          <div class="flex flex-wrap gap-2 border-t border-pandan px-5 py-4">
            @foreach($pbSosial as [$label, $href, $icon, $color])
              <a href="{{ $href }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-pandan px-3 py-1.5 text-sm font-semibold text-tinta hover:border-[var(--s)] hover:text-[var(--s)]" style="--s: {{ $color }}"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
            @endforeach
          </div>
        @endif
        @if($pbCoord)
          <div class="border-t border-pandan p-4">
            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pbCoord[0] }},{{ $pbCoord[1] }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-xl bg-diraja-400 px-4 py-2.5 text-sm font-bold text-selasih-950 hover:bg-diraja-300"><i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i>Navigasi ke lokasi</a>
          </div>
        @endif
      </div>

      @if($pbSame->count())
        <div class="rounded-3xl border border-pandan bg-white p-5 shadow-lembut">
          <p class="flex items-center gap-2 font-display text-lg font-semibold text-selasih-900"><i class="fa-solid {{ $pbStyle['icon'] }} text-[var(--c)]" aria-hidden="true"></i>{{ $pbCatName }} lainnya</p>
          <ul class="mt-3 divide-y divide-pandan">
            @foreach($pbSame as $s)
              <li><a href="{{ $s->link }}" class="flex items-center justify-between gap-3 py-2.5 text-[15px] font-medium text-tinta hover:text-selasih-700"><span class="min-w-0 truncate">{{ $s->title }}</span><i class="fa-solid fa-chevron-right text-xs text-redup" aria-hidden="true"></i></a></li>
            @endforeach
          </ul>
          @if($detail->category)
            <a href="{{ url($detail->category->url) }}" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-selasih-700 hover:underline">Semua {{ $pbCatName }} di peta <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
          @endif
        </div>
      @endif
    </div>
  </aside>
</div>

<script>
(function () {
  document.querySelectorAll('[data-pb-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var text = b.getAttribute('data-pb-copy');
      var done = function () { var t = b.innerHTML; b.innerHTML = '<i class="fa-solid fa-check"></i>Tersalin'; setTimeout(function () { b.innerHTML = t; }, 1500); };
      if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); return; }
      var ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      ta.remove();
    });
  });

  var el = document.getElementById('pb-dir-detail');
  if (!el) return;
  var tries = 0;
  (function wait() {
    if (window.L) return init();
    if (++tries > 120) { el.parentNode.querySelector('[data-pb-status]').textContent = 'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.'; return; }
    setTimeout(wait, 100);
  })();

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function pin(color, icon, small) {
    var s = small ? 26 : 40;
    return L.divIcon({
      className: 'pb-pin-wrap' + (small ? '' : ' is-active'),
      html: '<span class="pb-pin' + (small ? ' pb-pin--kecil' : '') + '" style="--c:' + esc(color) + '"><i class="fa-solid ' + esc(icon) + '"></i></span>',
      iconSize: [s, s], iconAnchor: [s / 2, Math.round(s / 2 + s * 0.71)], popupAnchor: [0, -Math.round(s * 1.05)]
    });
  }

  function init() {
    var L = window.L, wrap = el.parentNode;
    var here = [+el.dataset.lat, +el.dataset.lng];
    var map = L.map(el, { scrollWheelZoom: false, zoomControl: false }).setView(here, 16);
    L.control.zoom({ position: 'topright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(map);
    L.control.scale({ imperial: false, position: 'bottomright' }).addTo(map);
    var bases = {
      peta: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }),
      satelit: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics' })
    };
    var base = bases.peta.addTo(map);
    map.on('click focus', function () { map.scrollWheelZoom.enable(); });
    el.addEventListener('mouseleave', function () { map.scrollWheelZoom.disable(); });

    var main = L.marker(here, { icon: pin(el.dataset.color, el.dataset.icon, false), title: el.dataset.title, zIndexOffset: 1000 }).addTo(map);
    main.bindPopup(
      '<div class="p-4"><div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + esc(el.dataset.color) + '">' + esc(el.dataset.cat) + '</div>' +
      '<div class="mt-1 font-display text-base font-semibold leading-snug text-selasih-900">' + esc(el.dataset.title) + '</div>' +
      (el.dataset.alamat ? '<div class="mt-1 text-[13px] text-redup">' + esc(el.dataset.alamat) + '</div>' : '') +
      '<div class="mt-1 font-mono text-[11px] text-redup">' + here[0].toFixed(5) + ', ' + here[1].toFixed(5) + '</div></div>',
      { maxWidth: 260, minWidth: 220 }
    );

    var near = L.layerGroup();
    var pts = [];
    try { pts = JSON.parse(el.dataset.points || '[]'); } catch (e) {}
    pts.forEach(function (p) {
      var m = L.marker([p.lat, p.lng], { icon: pin(p.color, p.icon, true), title: p.title, riseOnHover: true });
      m.bindPopup(
        '<div class="p-3.5"><div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + esc(p.color) + '"><i class="fa-solid ' + esc(p.icon) + ' mr-1"></i>' + esc(p.cat) + '</div>' +
        '<div class="mt-1 font-semibold leading-snug text-selasih-900">' + esc(p.title) + '</div>' +
        (p.km ? '<div class="mt-0.5 text-xs text-redup">' + esc(p.km) + ' dari sini</div>' : '') +
        '<a href="' + esc(p.url) + '" class="mt-2.5 block rounded-lg bg-selasih-700 px-3 py-1.5 text-center text-xs font-semibold !text-white hover:bg-selasih-800">Lihat detail</a></div>',
        { maxWidth: 240, minWidth: 200 }
      );
      near.addLayer(m);
    });
    // Titik sudah urut dari yang terdekat: saat dicentang, peta diperluas ke lokasi ini + 6 terdekat.
    wrap.querySelector('[data-pb-sekitar]').addEventListener('change', function (e) {
      if (e.target.checked) {
        near.addTo(map);
        var b = L.latLngBounds([here].concat(pts.slice(0, 6).map(function (p) { return [p.lat, p.lng]; })));
        map.flyToBounds(b, { padding: [40, 40], maxZoom: 15, duration: 0.8 });
      } else {
        map.removeLayer(near);
        map.flyTo(here, 16, { duration: 0.6 });
      }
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
