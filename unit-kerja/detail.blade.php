{{-- Profil perangkat daerah. Data: $detail. --}}
@php
  $pbMaps = clean_url((string) $detail->field('google_maps'));
  $pbWeb = clean_url((string) $detail->field('website'));
  $pbSurvei = clean_url((string) $detail->field('link_survei'));
  $pbSurvei = filter_var($pbSurvei, FILTER_VALIDATE_URL) ? $pbSurvei : null;
  $pbKontak = array_filter([
      ['Alamat', $detail->field('alamat'), 'fa-solid fa-location-dot', $pbMaps && filter_var($pbMaps, FILTER_VALIDATE_URL) ? $pbMaps : null],
      ['Telepon', $detail->field('telp'), 'fa-solid fa-phone', $detail->field('telp') ? 'tel:' . preg_replace('/[^0-9+]/', '', $detail->field('telp')) : null],
      ['Email', $detail->field('email'), 'fa-regular fa-envelope', $detail->field('email') ? 'mailto:' . $detail->field('email') : null],
      ['Situs web', $pbWeb ? preg_replace('~^https?://~', '', rtrim($pbWeb, '/')) : null, 'fa-solid fa-globe', $pbWeb && filter_var($pbWeb, FILTER_VALIDATE_URL) ? $pbWeb : null],
  ], fn ($r) => !empty($r[1]));
  $pbIsKecamatan = $detail->category && $detail->category->slug === 'kecamatan';
  $pbChilds = $detail->childs()->published()->whereIn('type', ['kelurahan-desa', 'layanan'])->with('category')->orderBy('title')->get();
  $pbDesa = $pbChilds->where('type', 'kelurahan-desa');
  $pbLayanan = $pbChilds->where('type', 'layanan');

  // Berita & dokumen yang "Unit Terkait"-nya unit ini: tampilkan yang terbaru, sisanya lewat tautan "Lihat semua".
  $pbTerkait = fn (string $type) => $detail->childs()->published()->whereType($type);
  $pbBeritaTotal = $pbTerkait('berita')->count();
  $pbBerita = $pbBeritaTotal ? $pbTerkait('berita')->with('category')->latest('created_at')->take(4)->get() : collect();
  $pbDokumenTotal = $pbTerkait('download')->count();
  $pbDokumen = $pbDokumenTotal ? $pbTerkait('download')->with('category')->latest('created_at')->take(5)->get() : collect();
@endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'icon' => 'fa-building-columns',
  'crumbs' => array_values(array_filter([
      ['Perangkat Daerah', url('unit-kerja')],
      $detail->category ? [$detail->category->name, url($detail->category->url)] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    @if(count($pbKontak))
      <dl class="grid gap-3 sm:grid-cols-2">
        @foreach($pbKontak as $r)
          <div class="flex items-start gap-3 rounded-2xl border border-pandan bg-white px-4 py-3 shadow-lembut">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-selasih-50 text-selasih-600"><i class="{{ $r[2] }}" aria-hidden="true"></i></span>
            <div class="min-w-0">
              <dt class="text-xs text-redup">{{ $r[0] }}</dt>
              <dd class="break-words font-semibold text-tinta">
                @if($r[3])<a href="{{ $r[3] }}" @if(str_starts_with($r[3], 'http')) target="_blank" rel="noopener" @endif class="hover:text-selasih-700 hover:underline">{{ $r[1] }}</a>@else{{ $r[1] }}@endif
              </dd>
            </div>
          </div>
        @endforeach
      </dl>
    @endif

    @if($pbSurvei || $pbBeritaTotal || $pbDokumenTotal)
    <div class="mt-5 flex flex-wrap gap-3">
      @if($pbSurvei)
        <a href="{{ $pbSurvei }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl bg-diraja-400 px-5 text-sm font-semibold text-tinta hover:bg-diraja-300"><i class="fa-regular fa-face-smile" aria-hidden="true"></i> Isi Survei Kepuasan</a>
      @endif
      @foreach([['#berita', 'Berita', 'fa-regular fa-newspaper', $pbBeritaTotal], ['#dokumen', 'Dokumen', 'fa-solid fa-file-arrow-down', $pbDokumenTotal]] as [$href, $label, $icon, $total])
        @if($total)
          <a href="{{ $href }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-selasih-200 bg-white px-5 text-sm font-semibold text-selasih-800 hover:bg-selasih-50"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }} <span class="rounded-full bg-selasih-50 px-2 py-0.5 text-xs text-selasih-700">{{ $total }}</span></a>
        @endif
      @endforeach
    </div>
    @endif

    @if(!empty($detail->media))
      <figure class="mt-8 overflow-hidden rounded-3xl bg-pandan shadow-lembut">
        <img src="{{ $detail->thumbnail }}" alt="{{ $detail->title }}" class="h-auto w-full">
      </figure>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <div class="konten mt-8">{!! $detail->content !!}</div>
    @endif

    @if($pbLayanan->count())
      <section class="mt-12">
        <h2 class="mb-5 flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
          @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) Layanan yang dikelola
        </h2>
        <div class="grid gap-3 sm:grid-cols-2">
          @foreach($pbLayanan as $item)
            <a href="{{ $item->link }}" class="group flex items-center gap-3 rounded-2xl border border-pandan bg-white p-3 transition hover:border-selasih-200 hover:bg-selasih-50">
              <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-selasih-50">
                @if(!empty($item->media))<img src="{{ $item->thumbnail }}?size=small" alt="" class="h-7 w-7 object-contain" loading="lazy">@else<i class="fa-solid fa-hand-holding-heart text-selasih-600" aria-hidden="true"></i>@endif
              </span>
              <span class="font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $item->title }}</span>
            </a>
          @endforeach
        </div>
      </section>
    @endif

    @if($pbBerita->count())
      <section id="berita" class="mt-12 scroll-mt-28">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
            @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) Berita terkait
          </h2>
          @if($pbBeritaTotal > $pbBerita->count())
            <a href="{{ url('berita/unit-kerja/' . $detail->slug) }}" class="text-sm font-semibold text-selasih-700 hover:underline">Lihat semua ({{ $pbBeritaTotal }}) <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
          @endif
        </div>
        <div class="space-y-3">
          @foreach($pbBerita as $row)
            @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'list'])
          @endforeach
        </div>
      </section>
    @endif

    @if($pbDokumen->count())
      <section id="dokumen" class="mt-12 scroll-mt-28">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
            @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) Dokumen &amp; unduhan
          </h2>
          @if($pbDokumenTotal > $pbDokumen->count())
            <a href="{{ url('download/unit-kerja/' . $detail->slug) }}" class="text-sm font-semibold text-selasih-700 hover:underline">Lihat semua ({{ $pbDokumenTotal }}) <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
          @endif
        </div>
        <ul class="space-y-3">
          @foreach($pbDokumen as $row)
            @include(get_view('partials.file-row'), ['row' => $row, 'showCategory' => true])
          @endforeach
        </ul>
      </section>
    @endif

    @if($pbIsKecamatan || $pbDesa->count())
      <section class="mt-12" data-pb-filter>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h2 class="flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
            @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) Kelurahan &amp; Desa
            <span class="rounded-full bg-selasih-50 px-2.5 py-0.5 font-sans text-sm text-selasih-700" data-pb-filter-count>{{ $pbDesa->count() }}</span>
          </h2>
          @if($pbDesa->count() > 6)
            <label class="flex h-11 items-center gap-2 rounded-xl border border-pandan bg-white px-3 focus-within:border-selasih-400">
              <i class="fa-solid fa-magnifying-glass text-sm text-selasih-500" aria-hidden="true"></i>
              <span class="sr-only">Cari desa</span>
              <input type="search" placeholder="Cari desa…" class="w-40 bg-transparent text-sm outline-none" data-pb-filter-input>
            </label>
          @endif
        </div>
        @if($pbDesa->count())
          <div class="grid gap-3 sm:grid-cols-2">
            @foreach($pbDesa as $desa)
              <div data-pb-filter-item data-text="{{ $desa->title }}">
                @include(get_view('partials.unit-card'), ['unit' => $desa, 'label' => $desa->category->name ?? null])
              </div>
            @endforeach
          </div>
          <div data-pb-filter-empty hidden>@include(get_view('partials.empty'), ['message' => 'Desa tidak ditemukan.'])</div>
        @else
          @include(get_view('partials.empty'), ['message' => 'Belum ada data kelurahan dan desa.'])
        @endif
      </section>
    @endif

    <div class="mt-10 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>

  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
