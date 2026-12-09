{{--
  Penjelajah direktori bergaya GIS: ringkasan, lapisan kategori, pencarian, peta OpenStreetMap + daftar yang saling terhubung.
  Parameter: $pbActiveCat (slug kategori yang langsung disaring, opsional).
  Fungsi pb_dir_* ada di modules.blade.php. Data peta dibaca dari atribut data-* tiap item daftar.
--}}
@php
  $pbActiveCat = $pbActiveCat ?? null;
  $pbAll = collect(query()->index('directory'));
  $pbCats = collect(query()->index_category('directory'))->values();
  $pbStyles = [];
  foreach ($pbCats as $i => $c) {
      $pbStyles[$c->id] = pb_dir_style($c, $i);
  }
  $pbOther = ['color' => '#64748b', 'icon' => 'fa-location-dot'];

  $pbDesaIds = $pbAll->pluck('parent_id')->filter()->unique()->values()->all();
  $pbDesa = $pbDesaIds ? query()->select('id', 'title', 'parent_id')->whereIn('id', $pbDesaIds)->with('parent:id,title')->get()->keyBy('id') : collect();

  $pbRows = $pbAll->map(function ($p) use ($pbStyles, $pbOther, $pbDesa) {
      $desa = $p->parent_id ? $pbDesa->get($p->parent_id) : null;
      return (object) [
          'post' => $p,
          'coord' => pb_dir_coord($p->field('koordinat')),
          'style' => $pbStyles[$p->category_id] ?? $pbOther,
          'cat' => $p->category->slug ?? 'lainnya',
          'catName' => $p->category->name ?? 'Lainnya',
          'lokasi' => pb_dir_lokasi($desa),
          'kecamatan' => $desa->parent->title ?? null,
      ];
  })->sortBy(fn ($r) => mb_strtolower($r->post->title))->values();

  $pbPerCat = $pbRows->countBy('cat');
  $pbMapped = $pbRows->filter(fn ($r) => $r->coord)->count();
  $pbKec = $pbRows->pluck('kecamatan')->filter()->unique()->count();
  $pbCenter = pb_dir_coord(get_option('latitude') . ',' . get_option('longitude')) ?? [1.4667, 102.1095];
  $pbHasOther = $pbPerCat->has('lainnya');
@endphp

@if($pbRows->isEmpty())
  <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    @include(get_view('partials.empty'), ['message' => 'Belum ada data direktori.'])
  </div>
@else
@include(get_view('partials.leaflet'))
<div id="pb-dir" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-center="{{ implode(',', $pbCenter) }}" data-active="{{ $pbActiveCat }}">

  {{-- Ringkasan --}}
  <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach([
        ['Total lokasi', $pbRows->count(), 'fa-location-dot', 'terdaftar di direktori'],
        ['Titik terpetakan', $pbMapped, 'fa-map-location-dot', 'dari ' . $pbRows->count() . ' lokasi punya koordinat'],
        ['Kategori', $pbCats->count() + ($pbHasOther ? 1 : 0), 'fa-layer-group', 'lapisan data di peta'],
        ['Kecamatan', $pbKec, 'fa-map', 'wilayah yang tercakup'],
    ] as [$label, $value, $icon, $note])
      <div class="flex items-center gap-3 rounded-2xl border border-pandan bg-white px-4 py-3.5 shadow-lembut">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-selasih-50 text-selasih-600"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
        <div class="min-w-0">
          <dt class="text-xs font-medium text-redup">{{ $label }}</dt>
          <dd class="font-display text-2xl font-bold leading-tight text-selasih-900">{{ $value }}</dd>
          <dd class="truncate text-[11px] text-redup">{{ $note }}</dd>
        </div>
      </div>
    @endforeach
  </dl>

  {{-- Lapisan kategori --}}
  <div class="mt-6">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-diraja-700"><i class="fa-solid fa-layer-group mr-1" aria-hidden="true"></i> Lapisan peta</p>
    <div class="flex flex-wrap gap-2" role="group" aria-label="Tampilkan kategori di peta dan daftar">
      <button type="button" data-pb-all aria-pressed="true" class="inline-flex items-center gap-2 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 transition hover:border-selasih-300 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">
        Semua <span class="rounded-full bg-black/10 px-1.5 text-xs">{{ $pbRows->count() }}</span>
      </button>
      @php $pbChips = $pbCats->map(fn ($c, $i) => [$c->slug, $c->name, $pbStyles[$c->id]]); if ($pbHasOther) $pbChips->push(['lainnya', 'Lainnya', $pbOther]); @endphp
      @foreach($pbChips as [$slug, $name, $style])
        <button type="button" data-pb-lapis="{{ $slug }}" aria-pressed="true" style="--c: {{ $style['color'] }}" class="group/chip inline-flex items-center gap-2 rounded-full border border-pandan bg-white py-1.5 pl-1.5 pr-3.5 text-sm font-semibold text-redup transition hover:border-[var(--c)] aria-pressed:border-[var(--c)] aria-pressed:text-tinta aria-pressed:shadow-lembut">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-300 text-xs text-white transition group-aria-pressed/chip:bg-[var(--c)]"><i class="fa-solid {{ $style['icon'] }}" aria-hidden="true"></i></span>
          {{ $name }}
          <span class="text-xs font-medium text-redup">{{ $pbPerCat[$slug] ?? 0 }}</span>
        </button>
      @endforeach
    </div>
  </div>

  {{-- Pencarian & aksi --}}
  <div class="mt-4 flex flex-col gap-2.5 sm:flex-row">
    <label class="flex flex-1 items-center gap-2 rounded-2xl border-2 border-selasih-100 bg-white px-4 focus-within:border-selasih-500">
      <i class="fa-solid fa-magnifying-glass text-redup" aria-hidden="true"></i>
      <span class="sr-only">Cari lokasi</span>
      <input type="search" data-pb-search placeholder="Cari nama tempat, alamat, desa, atau kecamatan…" autocomplete="off" class="h-12 min-w-0 flex-1 bg-transparent outline-none placeholder:text-redup/70">
    </label>
    <button type="button" data-pb-locate class="inline-flex h-12 items-center justify-center gap-2 rounded-2xl bg-selasih-700 px-5 font-semibold text-white transition hover:bg-selasih-800 disabled:opacity-60">
      <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Lokasi saya
    </button>
  </div>
  <p data-pb-msg class="mt-2 hidden text-sm text-bata-600" role="status"></p>

  {{-- Peta + daftar --}}
  <div class="mt-5 overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut lg:grid lg:grid-cols-[minmax(0,1fr)_390px]">
    <div class="relative isolate scroll-mt-24" data-pb-map-wrap>
      <div data-pb-map class="pb-map h-[58vh] min-h-[380px] w-full bg-selasih-50 lg:h-[660px]" role="region" aria-label="Peta sebaran lokasi direktori"></div>

      <div class="absolute left-3 top-3 z-[500] flex flex-col gap-2">
        <div class="flex rounded-xl bg-white/95 p-1 text-[13px] font-semibold shadow-lembut ring-1 ring-black/5" role="group" aria-label="Jenis peta">
          <button type="button" data-pb-basemap="peta" aria-pressed="true" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-map mr-1" aria-hidden="true"></i>Peta</button>
          <button type="button" data-pb-basemap="satelit" aria-pressed="false" class="rounded-lg px-3 py-1.5 text-redup aria-pressed:bg-selasih-700 aria-pressed:text-white"><i class="fa-solid fa-satellite mr-1" aria-hidden="true"></i>Satelit</button>
        </div>
        <div class="flex gap-1.5">
          <button type="button" data-pb-fit class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/95 text-selasih-800 shadow-lembut ring-1 ring-black/5 hover:bg-white" aria-label="Tampilkan semua lokasi" title="Tampilkan semua lokasi"><i class="fa-solid fa-expand" aria-hidden="true"></i></button>
          <button type="button" data-pb-full class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/95 text-selasih-800 shadow-lembut ring-1 ring-black/5 hover:bg-white" aria-label="Layar penuh" aria-pressed="false" title="Layar penuh"><i class="fa-solid fa-maximize" aria-hidden="true"></i></button>
        </div>
      </div>

      <div class="pointer-events-none absolute bottom-3 left-3 z-[500] hidden rounded-lg bg-white/90 px-2.5 py-1 font-mono text-[11px] text-selasih-900 shadow-sm ring-1 ring-black/5 sm:block" data-pb-readout aria-hidden="true">Arahkan kursor ke peta</div>
      <div data-pb-status class="absolute inset-0 z-[600] flex items-center justify-center bg-selasih-50/80 text-sm font-medium text-selasih-800"><i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>Memuat peta…</div>
    </div>

    <aside class="flex min-h-0 flex-col border-t border-pandan lg:h-[660px] lg:border-l lg:border-t-0" aria-label="Daftar lokasi">
      <div class="flex items-center justify-between gap-3 border-b border-pandan bg-krem/60 px-4 py-3">
        <p class="text-sm text-redup"><strong class="text-base text-selasih-900" data-pb-count>{{ $pbRows->count() }}</strong> lokasi ditampilkan</p>
        <label class="flex items-center gap-1.5 text-sm text-redup">
          <span class="sr-only">Urutkan</span>
          <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
          <select data-pb-sort class="rounded-lg border border-pandan bg-white px-2 py-1 text-sm text-tinta">
            <option value="nama">Nama A-Z</option>
            <option value="kategori">Kategori</option>
            <option value="jarak" disabled>Terdekat</option>
          </select>
        </label>
      </div>

      <ol class="min-h-0 flex-1 divide-y divide-pandan overflow-y-auto" data-pb-list>
        @foreach($pbRows as $r)
          @php
            $p = $r->post;
            $alamat = $r->lokasi ?: $p->field('alamat');
            $search = mb_strtolower(implode(' ', array_filter([$p->title, $p->field('alamat'), $r->lokasi, $r->catName])));
          @endphp
          <li data-pb-item data-id="{{ $p->id }}" data-cat="{{ $r->cat }}" data-catname="{{ $r->catName }}" data-title="{{ $p->title }}" data-url="{{ $p->link }}"
              data-alamat="{{ $alamat }}" data-color="{{ $r->style['color'] }}" data-icon="{{ $r->style['icon'] }}" data-search="{{ $search }}"
              @if($r->coord) data-lat="{{ $r->coord[0] }}" data-lng="{{ $r->coord[1] }}" @endif
              @if($p->media) data-thumb="{{ $p->thumbnail }}" @endif
              style="--c: {{ $r->style['color'] }}">
            <article class="flex cursor-pointer gap-3 px-4 py-3.5 transition hover:bg-selasih-50/70 aria-[current=true]:bg-diraja-50" data-pb-card>
              <div class="relative h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-[color-mix(in_srgb,var(--c)_14%,white)]">
                @if($p->media)
                  <img src="{{ $p->thumbnail }}" alt="" class="h-full w-full object-cover" loading="lazy">
                @else
                  <span class="flex h-full w-full items-center justify-center text-xl text-[var(--c)]"><i class="fa-solid {{ $r->style['icon'] }}" aria-hidden="true"></i></span>
                @endif
              </div>
              <div class="min-w-0 flex-1">
                <p class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-[var(--c)]"><span class="h-1.5 w-1.5 rounded-full bg-[var(--c)]"></span>{{ $r->catName }}</p>
                <h3 class="mt-0.5 font-semibold leading-snug text-tinta"><a href="{{ $p->link }}" class="hover:text-selasih-700 hover:underline">{{ $p->title }}</a></h3>
                @if($alamat)<p class="mt-0.5 line-clamp-1 text-[13px] text-redup">{{ $alamat }}</p>@endif
                <div class="mt-2 flex flex-wrap items-center gap-1.5 text-xs">
                  <span data-pb-dist hidden class="rounded-full bg-selasih-100 px-2 py-0.5 font-semibold text-selasih-800"></span>
                  @if($r->coord)
                    <button type="button" data-pb-focus class="rounded-full border border-pandan px-2.5 py-0.5 font-semibold text-selasih-700 hover:border-selasih-300 hover:bg-white"><i class="fa-solid fa-crosshairs mr-1" aria-hidden="true"></i>Peta</button>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $r->coord[0] }},{{ $r->coord[1] }}" target="_blank" rel="noopener" class="rounded-full border border-pandan px-2.5 py-0.5 font-semibold text-selasih-700 hover:border-selasih-300 hover:bg-white"><i class="fa-solid fa-route mr-1" aria-hidden="true"></i>Rute</a>
                  @else
                    <span class="rounded-full bg-pandan px-2.5 py-0.5 text-redup"><i class="fa-solid fa-circle-exclamation mr-1" aria-hidden="true"></i>Belum ada titik koordinat</span>
                  @endif
                </div>
              </div>
            </article>
          </li>
        @endforeach
      </ol>
      <p data-pb-empty hidden class="px-4 py-12 text-center text-sm text-redup"><i class="fa-solid fa-magnifying-glass-location mb-2 block text-2xl text-selasih-300" aria-hidden="true"></i>Tidak ada lokasi yang cocok dengan filter.</p>
    </aside>
  </div>
  <p class="mt-3 text-xs text-redup"><i class="fa-solid fa-circle-info mr-1" aria-hidden="true"></i>Klik kanan (atau sentuh lama) di peta untuk melihat dan menyalin koordinat titik. Jarak dihitung garis lurus. Data peta &copy; kontributor OpenStreetMap.</p>
</div>

<script>
(function () {
  var root = document.getElementById('pb-dir');
  if (!root) return;
  var tries = 0;
  (function wait() {
    if (window.L && window.L.markerClusterGroup) return init();
    if (++tries > 120) {
      var st = root.querySelector('[data-pb-status]');
      if (st) st.innerHTML = 'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
      return;
    }
    setTimeout(wait, 100);
  })();

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function km(a, b) {
    var r = 6371, toR = Math.PI / 180, dLat = (b[0] - a[0]) * toR, dLng = (b[1] - a[1]) * toR;
    var h = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(a[0] * toR) * Math.cos(b[0] * toR) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    return 2 * r * Math.asin(Math.min(1, Math.sqrt(h)));
  }
  function jarak(k) { return k < 1 ? Math.max(10, Math.round(k * 100) * 10) + ' m' : (k < 10 ? k.toFixed(1).replace('.', ',') : Math.round(k)) + ' km'; }
  function salin(text, btn) {
    var done = function () { if (btn) { var t = btn.innerHTML; btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i>Tersalin'; setTimeout(function () { btn.innerHTML = t; }, 1500); } };
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); return; }
    var ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select();
    try { document.execCommand('copy'); done(); } catch (e) {}
    ta.remove();
  }

  function init() {
    var L = window.L;
    var mapEl = root.querySelector('[data-pb-map]');
    var wrap = root.querySelector('[data-pb-map-wrap]');
    var list = root.querySelector('[data-pb-list]');
    var items = [].slice.call(root.querySelectorAll('[data-pb-item]'));
    var chips = [].slice.call(root.querySelectorAll('[data-pb-lapis]'));
    var allBtn = root.querySelector('[data-pb-all]');
    var search = root.querySelector('[data-pb-search]');
    var sortSel = root.querySelector('[data-pb-sort]');
    var msg = root.querySelector('[data-pb-msg]');
    var center = (root.getAttribute('data-center') || '1.4667,102.1095').split(',').map(Number);
    var desktop = window.matchMedia('(min-width: 1024px)');

    var map = L.map(mapEl, { zoomControl: false, scrollWheelZoom: false, worldCopyJump: true }).setView(center, 10);
    L.control.zoom({ position: 'topright', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(map);
    L.control.scale({ imperial: false, position: 'bottomright' }).addTo(map);
    var bases = {
      peta: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }),
      satelit: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics' })
    };
    var base = bases.peta.addTo(map);
    map.on('click focus', function () { map.scrollWheelZoom.enable(); });
    mapEl.addEventListener('mouseleave', function () { map.scrollWheelZoom.disable(); });

    var cluster = L.markerClusterGroup({
      showCoverageOnHover: false, maxClusterRadius: 48, spiderfyOnMaxZoom: true,
      iconCreateFunction: function (c) { return L.divIcon({ html: '<span class="pb-cluster">' + c.getChildCount() + '</span>', className: 'pb-cluster-wrap', iconSize: [42, 42] }); }
    });
    map.addLayer(cluster);

    function pinIcon(el, small) {
      var s = small ? 26 : 34;
      return L.divIcon({
        className: 'pb-pin-wrap',
        html: '<span class="pb-pin' + (small ? ' pb-pin--kecil' : '') + '" style="--c:' + esc(el.dataset.color) + '"><i class="fa-solid ' + esc(el.dataset.icon) + '"></i></span>',
        iconSize: [s, s], iconAnchor: [s / 2, Math.round(s / 2 + s * 0.71)], popupAnchor: [0, -Math.round(s * 1.05)]
      });
    }
    function popup(el) {
      var lat = el.dataset.lat, lng = el.dataset.lng, box = document.createElement('div');
      if (el.dataset.thumb) {
        var pic = document.createElement('img');
        pic.src = el.dataset.thumb; pic.alt = ''; pic.className = 'block h-32 w-full object-cover';
        box.appendChild(pic);
      }
      var body = document.createElement('div');
      body.className = 'p-4';
      body.innerHTML =
        '<div class="text-[11px] font-semibold uppercase tracking-wide" style="color:' + esc(el.dataset.color) + '"><i class="fa-solid ' + esc(el.dataset.icon) + ' mr-1"></i>' + esc(el.dataset.catname) + '</div>' +
        '<div class="mt-1 font-display text-base font-semibold leading-snug text-selasih-900">' + esc(el.dataset.title) + '</div>' +
        (el.dataset.alamat ? '<div class="mt-1 text-[13px] text-redup">' + esc(el.dataset.alamat) + '</div>' : '') +
        (el.dataset.km ? '<div class="mt-1 text-xs font-semibold text-selasih-700"><i class="fa-solid fa-person-walking mr-1"></i>' + jarak(+el.dataset.km) + ' dari Anda</div>' : '') +
        '<div class="mt-1 font-mono text-[11px] text-redup">' + (+lat).toFixed(5) + ', ' + (+lng).toFixed(5) + '</div>' +
        '<div class="mt-3 flex gap-2">' +
          '<a href="' + esc(el.dataset.url) + '" class="flex-1 rounded-xl bg-selasih-700 px-3 py-2 text-center text-[13px] font-semibold !text-white hover:bg-selasih-800">Detail</a>' +
          '<a href="https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng + '" target="_blank" rel="noopener" class="flex-1 rounded-xl border border-pandan px-3 py-2 text-center text-[13px] font-semibold !text-selasih-800 hover:bg-selasih-50"><i class="fa-solid fa-route mr-1"></i>Rute</a>' +
        '</div>';
      box.appendChild(body);
      return box;
    }

    items.forEach(function (el) {
      if (!el.dataset.lat) return;
      var m = L.marker([+el.dataset.lat, +el.dataset.lng], { icon: pinIcon(el), title: el.dataset.title, alt: el.dataset.title, riseOnHover: true });
      m.bindPopup(function () { return popup(el); }, { maxWidth: 280, minWidth: 260, autoPanPaddingTopLeft: [10, 90] });
      m.on('click', function () { select(el, true); });
      m.on('popupclose', function () { mark(el, false); });
      el._pbMarker = m;
    });

    var active = {};
    chips.forEach(function (c) { active[c.getAttribute('data-pb-lapis')] = true; });
    var query = '';

    function allOn() { return chips.every(function (c) { return active[c.getAttribute('data-pb-lapis')]; }); }
    function visibleMarkers() { return items.filter(function (el) { return !el.hidden && el._pbMarker; }).map(function (el) { return el._pbMarker; }); }
    function fit(animate) {
      var ms = visibleMarkers();
      if (!ms.length) return;
      if (ms.length === 1) { map.setView(ms[0].getLatLng(), 15, { animate: animate }); return; }
      map.fitBounds(L.featureGroup(ms).getBounds(), { padding: [48, 48], maxZoom: 15, animate: animate });
    }
    function apply(refit) {
      var shown = 0;
      items.forEach(function (el) {
        var ok = active[el.dataset.cat] && (!query || el.dataset.search.indexOf(query) !== -1);
        el.hidden = !ok;
        if (ok) shown++;
      });
      cluster.clearLayers();
      cluster.addLayers(visibleMarkers());
      chips.forEach(function (c) { c.setAttribute('aria-pressed', active[c.getAttribute('data-pb-lapis')] ? 'true' : 'false'); });
      allBtn.setAttribute('aria-pressed', allOn() ? 'true' : 'false');
      root.querySelector('[data-pb-count]').textContent = shown;
      root.querySelector('[data-pb-empty]').hidden = shown > 0;
      if (refit) fit(true);
    }

    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        var key = c.getAttribute('data-pb-lapis');
        if (allOn()) { Object.keys(active).forEach(function (k) { active[k] = k === key; }); }
        else { active[key] = !active[key]; }
        if (!Object.keys(active).some(function (k) { return active[k]; })) Object.keys(active).forEach(function (k) { active[k] = true; });
        apply(true);
      });
    });
    allBtn.addEventListener('click', function () { Object.keys(active).forEach(function (k) { active[k] = true; }); apply(true); });

    var timer;
    search.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { query = search.value.trim().toLowerCase(); apply(true); }, 250);
    });

    function mark(el, on) {
      el.querySelector('[data-pb-card]').setAttribute('aria-current', on ? 'true' : 'false');
      var me = el._pbMarker && el._pbMarker.getElement();
      if (me) me.classList.toggle('is-active', on);
    }
    function select(el, fromMap) {
      items.forEach(function (o) { if (o !== el) mark(o, false); });
      mark(el, true);
      if (fromMap && desktop.matches) list.scrollTo({ top: el.offsetTop - list.offsetTop - 8, behavior: 'smooth' });
    }
    function focusItem(el) {
      var m = el._pbMarker;
      if (!m) return;
      if (!desktop.matches) wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
      select(el, false);
      cluster.zoomToShowLayer(m, function () {
        map.setView(m.getLatLng(), Math.max(map.getZoom(), 15), { animate: true });
        m.openPopup();
        mark(el, true);
      });
    }
    items.forEach(function (el) {
      el.querySelector('[data-pb-card]').addEventListener('click', function (e) {
        if (e.target.closest('a')) return;
        focusItem(el);
      });
      el.addEventListener('mouseenter', function () { var me = el._pbMarker && el._pbMarker.getElement(); if (me) me.classList.add('is-hover'); });
      el.addEventListener('mouseleave', function () { var me = el._pbMarker && el._pbMarker.getElement(); if (me) me.classList.remove('is-hover'); });
    });

    function sortList(by) {
      var sorted = items.slice().sort(function (a, b) {
        if (by === 'jarak') return (a.dataset.km ? +a.dataset.km : 1e9) - (b.dataset.km ? +b.dataset.km : 1e9);
        if (by === 'kategori') return (a.dataset.catname + a.dataset.title).localeCompare(b.dataset.catname + b.dataset.title, 'id');
        return a.dataset.title.localeCompare(b.dataset.title, 'id');
      });
      sorted.forEach(function (el) { list.appendChild(el); });
    }
    sortSel.addEventListener('change', function () { sortList(sortSel.value); });

    root.querySelectorAll('[data-pb-basemap]').forEach(function (b) {
      b.addEventListener('click', function () {
        var key = b.getAttribute('data-pb-basemap');
        if (bases[key] === base) return;
        map.removeLayer(base); base = bases[key].addTo(map); base.bringToBack();
        root.querySelectorAll('[data-pb-basemap]').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
      });
    });
    root.querySelector('[data-pb-fit]').addEventListener('click', function () { fit(true); });

    var fullBtn = root.querySelector('[data-pb-full]');
    function setFull(on) {
      wrap.classList.toggle('pb-map-full', on);
      document.documentElement.classList.toggle('overflow-hidden', on);
      fullBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
      fullBtn.innerHTML = '<i class="fa-solid ' + (on ? 'fa-minimize' : 'fa-maximize') + '" aria-hidden="true"></i>';
      fullBtn.setAttribute('aria-label', on ? 'Keluar layar penuh' : 'Layar penuh');
      setTimeout(function () { map.invalidateSize(); }, 60);
    }
    fullBtn.addEventListener('click', function () { setFull(!wrap.classList.contains('pb-map-full')); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && wrap.classList.contains('pb-map-full')) setFull(false); });

    var readout = root.querySelector('[data-pb-readout]');
    map.on('mousemove', function (e) { readout.textContent = e.latlng.lat.toFixed(5) + ', ' + e.latlng.lng.toFixed(5); });
    map.on('contextmenu', function (e) {
      var t = e.latlng.lat.toFixed(6) + ', ' + e.latlng.lng.toFixed(6);
      L.popup({ maxWidth: 270, minWidth: 250 }).setLatLng(e.latlng).setContent(
        '<div class="p-3.5"><div class="text-xs font-semibold uppercase tracking-wide text-diraja-700"><i class="fa-solid fa-crosshairs mr-1"></i>Koordinat titik</div>' +
        '<div class="mt-1 font-mono text-sm text-selasih-900">' + t + '</div>' +
        '<div class="mt-2.5 flex gap-2"><button type="button" data-pb-copy="' + t + '" class="flex-1 rounded-lg bg-selasih-700 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-selasih-800"><i class="fa-solid fa-copy mr-1"></i>Salin</button>' +
        '<a href="https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(t) + '" target="_blank" rel="noopener" class="flex-1 rounded-lg border border-pandan px-2.5 py-1.5 text-center text-xs font-semibold !text-selasih-800">Google Maps</a></div></div>'
      ).openOn(map);
    });
    mapEl.addEventListener('click', function (e) {
      var b = e.target.closest('[data-pb-copy]');
      if (b) salin(b.getAttribute('data-pb-copy'), b);
    });

    var meLayer = null;
    var locBtn = root.querySelector('[data-pb-locate]');
    function say(text) { msg.textContent = text; msg.classList.toggle('hidden', !text); }
    locBtn.addEventListener('click', function () {
      if (!navigator.geolocation) { say('Peramban Anda tidak mendukung deteksi lokasi.'); return; }
      locBtn.disabled = true; say('');
      navigator.geolocation.getCurrentPosition(function (pos) {
        locBtn.disabled = false;
        var me = [pos.coords.latitude, pos.coords.longitude];
        if (meLayer) map.removeLayer(meLayer);
        meLayer = L.layerGroup([
          L.circle(me, { radius: Math.min(pos.coords.accuracy || 50, 2000), color: '#2563eb', weight: 1, fillOpacity: 0.08 }),
          L.marker(me, { icon: L.divIcon({ className: '', html: '<span class="pb-me"></span>', iconSize: [18, 18] }), title: 'Lokasi Anda', zIndexOffset: 1000 }).bindPopup('<div class="p-3 text-sm font-semibold text-selasih-900">Lokasi Anda</div>')
        ]).addTo(map);
        items.forEach(function (el) {
          var badge = el.querySelector('[data-pb-dist]');
          if (!el.dataset.lat) return;
          var k = km(me, [+el.dataset.lat, +el.dataset.lng]);
          el.dataset.km = k;
          badge.textContent = jarak(k);
          badge.hidden = false;
        });
        var opt = sortSel.querySelector('option[value="jarak"]');
        opt.disabled = false; sortSel.value = 'jarak'; sortList('jarak');
        var near = items.filter(function (el) { return el.dataset.km && !el.hidden; }).sort(function (a, b) { return a.dataset.km - b.dataset.km; }).slice(0, 3);
        var pts = [me].concat(near.map(function (el) { return [+el.dataset.lat, +el.dataset.lng]; }));
        map.fitBounds(L.latLngBounds(pts), { padding: [60, 60], maxZoom: 15 });
        say(near.length ? 'Lokasi terdekat: ' + near[0].dataset.title + ' (' + jarak(+near[0].dataset.km) + ').' : '');
        msg.classList.replace('text-bata-600', 'text-selasih-700');
      }, function (err) {
        locBtn.disabled = false;
        msg.classList.replace('text-selasih-700', 'text-bata-600');
        say(err.code === 1 ? 'Izin lokasi ditolak. Aktifkan izin lokasi di peramban untuk melihat jarak.' : 'Lokasi Anda tidak dapat ditentukan. Coba lagi beberapa saat.');
      }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 });
    });

    var preset = root.getAttribute('data-active');
    if (preset && Object.prototype.hasOwnProperty.call(active, preset)) Object.keys(active).forEach(function (k) { active[k] = k === preset; });
    apply(false);
    fit(false);
    root.querySelector('[data-pb-status]').remove();

    var fokus = new URLSearchParams(window.location.search).get('fokus');
    var target = fokus && items.filter(function (el) { return el.dataset.id === fokus; })[0];
    if (target) {
      if (target.hidden) { Object.keys(active).forEach(function (k) { active[k] = true; }); apply(false); }
      setTimeout(function () { focusItem(target); select(target, true); }, 300);
    }
  }
})();
</script>
@endif
