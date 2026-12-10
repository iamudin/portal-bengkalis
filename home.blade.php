@php
  $pbFileOpt = fn($k) => (($v = trim((string) get_option($k))) !== '' && preg_match('~^(https?:)?/~', $v)) ? $v : null;
  $pbOn = fn($k) => in_array(strtolower(trim((string) get_option($k))), ['true', '1', 'on', 'yes'], true);
  $pbHeroBg = $pbFileOpt('hero_bg');
  $pbVideoMode = $pbOn('mode_header');
  $pbVideoFile = $pbVideoMode ? $pbFileOpt('video_header') : null;
  $pbVideoUrl = $pbVideoMode ? trim((string) get_option('url_video_header')) : '';
  $pbYoutubeId = null;
  if (!$pbVideoFile && $pbVideoUrl && preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $pbVideoUrl, $m)) {
    $pbYoutubeId = $m[1];
  }
  $pbVideoSrc = $pbVideoFile ?: (!$pbYoutubeId && $pbVideoUrl ? $pbVideoUrl : null);
  $pbVideoMobile = $pbOn('putar_video_di_ponsel');

  $pbCountdown = query()->withTenant()->onType('countdown')->select('id', 'data_field', 'title')->published()->latest('created_at')->get()
    ->first(fn($e) => $e->field('waktu') && strtotime($e->field('waktu')) > time() - 86400);
  $pbCountdownTime = $pbCountdown ? strtotime($pbCountdown->field('waktu')) : null;

  $pbLayanan = query()->index_sort_by_category('layanan');
  // Ikon kelompok layanan, dicocokkan dari kata di slug kategori supaya tiap kelompok mudah dibedakan sekilas
  $pbLayananIkon = fn($cat) => collect([
    'penduduk|sipil' => 'fa-id-card',
    'izin|investasi|usaha' => 'fa-file-signature',
    'sehat' => 'fa-heart-pulse',
    'didik|sekolah' => 'fa-graduation-cap',
    'sosial|sejahtera|bantuan' => 'fa-hands-holding-child',
    'pengaduan|informasi|aspirasi' => 'fa-comments',
    'pajak|retribusi' => 'fa-coins',
    'hubungan|transportasi|roro' => 'fa-ferry',
    'kerja' => 'fa-briefcase',
    'wisata|budaya' => 'fa-umbrella-beach',
  ])->first(fn($ikon, $kata) => preg_match("/{$kata}/", $cat->slug)) ?? 'fa-hand-holding-heart';
  $pbUnit = query()->index_sort_by_category('unit-kerja');

  $pbBanners = collect(get_banner('home', 8));
  if ($pbBanners->isEmpty() && $pbFileOpt('banner_home')) {
    $pbBanners = collect([(object) ['image' => $pbFileOpt('banner_home'), 'link' => null, 'name' => 'Banner ' . get_option('site_title'), 'description' => null]]);
  }

  $pbBerita = query()->index_limit('berita', 7);
  $pbPengumuman = query()->index_limit('pengumuman', 4);
  $pbAgenda = get_module('event') ? query()->index_limit('event', 4) : collect();
  $pbUnduhan = get_module('download') ? query()->index_limit('download', 5) : collect();
  $pbSideBanner = get_banner('sidebar');

  $pbStats = cache()->remember(get_current_host() . ':pb-home-stats', 3600, function () {
    $count = fn($type) => query()->withTenant()->onType($type)->published()->count();
    return array_filter([
      ['Perangkat Daerah', $count('unit-kerja'), 'fa-solid fa-building-columns', url('unit-kerja')],
      ['Kecamatan', query()->withTenant()->onType('unit-kerja')->published()->whereHas('category', fn($q) => $q->where('slug', 'kecamatan'))->count(), 'fa-solid fa-map-location-dot', url('kelurahan-desa')],
      ['Kelurahan & Desa', $count('kelurahan-desa'), 'fa-solid fa-house-flag', url('kelurahan-desa')],
      ['Layanan Digital', $count('layanan'), 'fa-solid fa-laptop-file', url('layanan')],
    ], fn($s) => $s[1] > 0);
  });

  $pbContactPhone = get_option('telepon');
  $pbContactWa = preg_replace('/[^0-9]/', '', (string) get_option('whatsapp'));
  if (str_starts_with($pbContactWa, '0'))
    $pbContactWa = '62' . substr($pbContactWa, 1);
@endphp

{{-- ================= HERO ================= --}}
<section class="group/hero di-bawah-nav relative isolate overflow-hidden bg-selasih-900" data-pb-hero data-video="off"
  data-video-mobile="{{ $pbVideoMobile ? '1' : '0' }}" aria-labelledby="pb-hero-title">
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    @if($pbHeroBg)
      <img src="{{ $pbHeroBg }}" alt="" class="h-full w-full object-cover" fetchpriority="high">
    @else
      <div class="motif-songket-terang h-full w-full bg-gradient-to-br from-selasih-700 via-selasih-800 to-selasih-950">
      </div>
    @endif

    @if($pbVideoSrc)
      <video
        class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-1000 group-data-[video=on]/hero:opacity-100"
        data-pb-video muted loop playsinline preload="none" @if($pbHeroBg) poster="{{ $pbHeroBg }}" @endif>
        <source data-src="{{ $pbVideoSrc }}" type="video/mp4">
      </video>
    @elseif($pbYoutubeId)
      <div
        class="absolute inset-0 overflow-hidden opacity-0 transition-opacity duration-1000 group-data-[video=on]/hero:opacity-100"
        data-pb-yt
        data-src="https://www.youtube-nocookie.com/embed/{{ $pbYoutubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $pbYoutubeId }}&controls=0&disablekb=1&modestbranding=1&playsinline=1&rel=0&iv_load_policy=3">
      </div>
    @endif

    <div class="absolute inset-0 bg-gradient-to-b from-selasih-950/75 via-selasih-900/55 to-selasih-950/85"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgb(223_173_74/0.18),transparent_60%)]"></div>
  </div>

  <div
    class="mx-auto grid min-h-[34rem] max-w-7xl content-center items-center gap-10 px-4 pb-32 pt-14 sm:px-6 md:min-h-[38rem] lg:grid-cols-12 lg:px-8">
    <div class="max-w-3xl lg:col-span-8">
      <p
        class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-sm font-medium text-diraja-100 ring-1 ring-white/15 backdrop-blur-sm">
        @include(get_view('partials.ornamen'), ['class' => 'h-4 w-4 text-diraja-300'])
        Selamat datang di Portal Resmi
      </p>
      <h1 id="pb-hero-title"
        class="text-balance mt-5 font-display text-4xl font-bold leading-[1.15] text-white sm:text-5xl lg:text-6xl">
        {{ get_option('judul_header') ?: 'Pemerintah Kabupaten Bengkalis' }}
      </h1>
      <p class="mt-4 max-w-2xl text-lg text-selasih-50/90 sm:text-xl">
        {{ get_option('tagline_header') ?: 'Informasi, layanan, dan berita resmi Pemerintah Kabupaten Bengkalis dalam satu pintu.' }}
      </p>

      <form action="{{ url('search') }}" method="get" role="search" class="mt-8 max-w-2xl">
        <label for="pb-hero-search" class="sr-only">Cari layanan atau informasi</label>
        <div
          class="flex items-center gap-2 rounded-2xl bg-white p-2 shadow-angkat ring-1 ring-black/5 focus-within:ring-4 focus-within:ring-diraja-300/60">
          <i class="fa-solid fa-magnifying-glass pl-3 text-lg text-selasih-500" aria-hidden="true"></i>
          <input id="pb-hero-search" type="search" name="keyword" required minlength="2"
            placeholder="Cari layanan, berita, atau dokumen…"
            class="h-12 min-w-0 flex-1 bg-transparent text-base text-tinta outline-none placeholder:text-redup/70 sm:text-lg">
          <button type="submit"
            class="h-12 shrink-0 rounded-xl bg-diraja-400 px-5 font-semibold text-tinta transition hover:bg-diraja-300 sm:px-7">Cari</button>
        </div>
      </form>
      <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
        <span class="text-selasih-100/80">Temukan Cepat : </span>
        @foreach(['Wisata Bengkalis', 'Mall Pelayanan', 'Antrian Roro', 'Directory'] as $q)
          <a href="{{ url(str($q)->slug()) }}"
            class="rounded-full bg-white/10 px-3 py-1 text-white ring-1 ring-white/20 backdrop-blur-sm transition hover:bg-white/20">{{ $q }}</a>
        @endforeach
      </div>
    </div>

    <div class="flex flex-wrap gap-3 lg:col-span-4 lg:flex-col lg:items-stretch lg:pl-6">
      <nav aria-label="Akses cepat"
        class="hidden rounded-3xl bg-white/10 p-3 text-white ring-1 ring-white/15 backdrop-blur-md lg:block">
        <p class="px-3 pb-2 pt-1 text-xs font-semibold uppercase tracking-[0.16em] text-diraja-200">Akses cepat</p>
        @foreach([['Layanan Publik', url('layanan'), 'fa-hand-holding-heart'], ['Pengumuman', url('pengumuman'), 'fa-bullhorn'], ['Dokumen & Unduhan', url('download'), 'fa-file-arrow-down'], ['Perangkat Daerah', url('unit-kerja'), 'fa-building-columns'], ['Kelurahan & Desa', url('kelurahan-desa'), 'fa-house-flag']] as $q)
          <a href="{{ $q[1] }}"
            class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 transition hover:bg-white/10">
            <span
              class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-diraja-200 ring-1 ring-white/10"><i
                class="fa-solid {{ $q[2] }} text-sm" aria-hidden="true"></i></span>
            <span class="flex-1 font-medium">{{ $q[0] }}</span>
            <i class="fa-solid fa-arrow-right text-xs text-white/60 transition group-hover:translate-x-0.5 group-hover:text-white"
              aria-hidden="true"></i>
          </a>
        @endforeach
      </nav>

      @if($pbCountdown)
        <div
          class="max-w-xs rounded-2xl bg-white/10 px-4 py-3 text-white ring-1 ring-white/15 backdrop-blur-md lg:max-w-none"
          data-pb-countdown data-target="{{ date('Y-m-d\TH:i:s', $pbCountdownTime) }}">
          <p class="line-clamp-1 text-xs text-selasih-100/80"><i class="fa-solid fa-hourglass-half mr-1 text-diraja-300"
              aria-hidden="true"></i>{{ $pbCountdown->title }} &middot;
            {{ \Carbon\Carbon::createFromTimestamp($pbCountdownTime)->translatedFormat('d F Y') }}
          </p>
          <p class="font-mono text-xl font-semibold tracking-wider text-diraja-200" data-pb-countdown-text>&nbsp;</p>
        </div>
      @endif
    </div>
  </div>

  @if($pbVideoSrc || $pbYoutubeId)
    <button type="button"
      class="absolute bottom-24 right-4 flex h-11 w-11 items-center justify-center rounded-full bg-black/35 text-white ring-1 ring-white/25 backdrop-blur transition hover:bg-black/55 sm:right-6 lg:right-8"
      data-pb-video-toggle aria-pressed="false" aria-label="Jeda video latar" hidden>
      <i class="fa-solid fa-pause" aria-hidden="true"></i>
    </button>
  @endif
  <div class="motif-rebung absolute inset-x-0 bottom-0 h-3 text-krem" aria-hidden="true"></div>
</section>

{{-- ================= LAYANAN CEPAT ================= --}}
@if($pbLayanan->count())
  <section class="relative z-10 mx-auto -mt-20 max-w-7xl px-4 sm:px-6 lg:px-8" aria-labelledby="pb-layanan-title"
    data-pb-tabs>
    {{-- Panel berbentuk daun (.pb-daun di input.css): oval di kiri atas & kanan bawah, runcing di dua sudut lainnya --}}
    <div
      class="pb-daun border border-pandan bg-white px-5 pb-12 pt-10 shadow-angkat sm:px-8 lg:grid lg:grid-cols-[17rem_minmax(0,1fr)] lg:gap-8 lg:px-15 lg:pb-15 lg:pt-15 xl:grid-cols-[19rem_minmax(0,1fr)]">
      @foreach(['kiri-atas', 'kanan-atas', 'kanan-bawah', 'kiri-bawah'] as $sudut)
        <span class="pb-sudut pb-sudut--{{ $sudut }}" aria-hidden="true"></span>
      @endforeach

      <div class="min-w-0">
        <h2 id="pb-layanan-title" class="font-display text-2xl font-semibold text-selasih-900 lg:text-[1.75rem]">Layanan
          untuk Anda</h2>
        <p class="mt-1 text-[15px] text-redup">Pilih kelompok, lalu klik layanan yang dibutuhkan.</p>

        {{-- Ponsel: baris yang bisa digeser. Desktop: daftar vertikal supaya semua kelompok terlihat sekaligus --}}
        <div role="tablist" aria-label="Kelompok layanan"
          class="pb-tab-geser scrollbar-none -mx-5 mt-5 flex gap-2 overflow-x-auto pb-1 pl-5 pr-12 sm:-mx-8 sm:pl-8 lg:mx-0 lg:flex-col lg:gap-1 lg:overflow-visible lg:p-0">
          @foreach($pbLayanan as $cat)
            <button type="button" role="tab" id="pb-lt-{{ $cat->slug }}" aria-controls="pb-lp-{{ $cat->slug }}"
              aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}"
              class="group flex shrink-0 scroll-mx-12 items-center gap-2.5 rounded-[1.1rem_0.3rem] border border-pandan bg-krem py-2 pl-2 pr-3 text-left text-sm font-semibold text-selasih-800 transition hover:border-selasih-300 hover:bg-selasih-50 aria-selected:border-selasih-700 aria-selected:bg-selasih-700 aria-selected:text-white aria-selected:shadow-lembut lg:w-full lg:border-transparent lg:bg-transparent">
              <span
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-[0.8rem_0.25rem] bg-white text-selasih-600 ring-1 ring-pandan transition group-aria-selected:bg-diraja-300 group-aria-selected:text-selasih-950 group-aria-selected:ring-diraja-300">
                <i class="fa-solid {{ $pbLayananIkon($cat) }} text-[13px]" aria-hidden="true"></i>
              </span>
              <span class="max-w-36 flex-1 text-balance leading-tight lg:max-w-none lg:leading-snug">{{ $cat->name }}</span>
              <span
                class="hidden min-w-6 rounded-full bg-selasih-50 px-1.5 py-0.5 text-center text-xs font-semibold text-selasih-700 transition group-aria-selected:bg-white/15 group-aria-selected:text-white lg:block">{{ $cat->posts->count() }}<span
                  class="sr-only"> layanan</span></span>
            </button>
          @endforeach
        </div>
      </div>

      <div class="mt-6 flex min-w-0 flex-col lg:mt-0 lg:border-l lg:border-pandan lg:pl-8">
        @foreach($pbLayanan as $cat)
          <div role="tabpanel" id="pb-lp-{{ $cat->slug }}" aria-labelledby="pb-lt-{{ $cat->slug }}"
            @unless($loop->first) hidden @endunless>
            <h3 class="mb-4 hidden items-center gap-2.5 font-display text-lg font-semibold text-selasih-900 lg:flex">
              @include(get_view('partials.ornamen'), ['class' => 'h-5 w-5 shrink-0 text-diraja-500']) {{ $cat->name }}
            </h3>
            <div class="grid gap-3 sm:grid-cols-2">
              @foreach($cat->posts->take(12) as $item)
                <a href="{{ $item->link }}" style="--i: {{ $loop->index }}"
                  class="pb-muncul group flex items-center gap-3.5 rounded-[1.4rem_0.4rem] border border-pandan bg-krem p-3.5 transition hover:-translate-y-0.5 hover:border-diraja-300 hover:bg-white hover:shadow-lembut">
                  <span
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[1rem_0.3rem] bg-white text-selasih-600 ring-1 ring-pandan transition group-hover:ring-diraja-300 {{ empty($item->media) ? 'group-hover:bg-selasih-700 group-hover:text-white' : '' }}">
                    @if(!empty($item->media))
                      <img src="{{ $item->thumbnail }}?size=small" alt="" class="h-8 w-8 object-contain" loading="lazy">
                    @else
                      <i class="fa-solid {{ $pbLayananIkon($cat) }} text-lg" aria-hidden="true"></i>
                    @endif
                  </span>
                  <span class="min-w-0 flex-1">
                    <span
                      class="line-clamp-3 text-[15px] font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $item->title }}</span>
                    @if(!empty($item->description))
                      <span class="mt-0.5 line-clamp-2 text-[13px] leading-snug text-redup">{{ $item->description }}</span>
                    @endif
                  </span>
                  <i class="fa-solid fa-arrow-right shrink-0 text-xs text-selasih-300 transition group-hover:translate-x-1 group-hover:text-diraja-600"
                    aria-hidden="true"></i>
                </a>
              @endforeach
            </div>
            @if($cat->posts->count() > 12)
              <a href="{{ $cat->link }}"
                class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-selasih-700 hover:text-diraja-700">Lihat
                semua {{ $cat->posts->count() }} layanan {{ $cat->name }} <i class="fa-solid fa-arrow-right text-xs"
                  aria-hidden="true"></i></a>
            @endif
          </div>
        @endforeach
        <p class="mt-6 text-sm text-redup lg:mt-auto lg:pt-6">Tidak menemukan yang dicari?
          <a href="{{ url('layanan') }}"
            class="font-semibold text-selasih-700 underline decoration-diraja-300 decoration-2 underline-offset-4 hover:text-diraja-700">Cari
            di semua layanan</a>
        </p>
      </div>
    </div>
  </section>
@endif

{{-- ================= SLOT BANNER ================= --}}
@if($pbBanners->count())
  <section class="mx-auto mt-12 max-w-7xl px-4 sm:px-6 lg:px-8" aria-roledescription="carousel"
    aria-label="Banner informasi">
    <div class="relative overflow-hidden rounded-3xl bg-pandan shadow-lembut" data-pb-carousel data-interval="6000">
      {{-- Semua slide memakai satu rasio (--pb-ratio, default 1600x560 = 20/7; diganti JS sesuai banner pertama)
      agar tinggi tidak ikut placeholder shimmer.gif dari lazyload core sebelum gambar dimuat. --}}
      <div class="scrollbar-none flex snap-x snap-mandatory items-start overflow-x-auto" data-pb-track>
        @foreach($pbBanners as $banner)
          <div class="relative w-full shrink-0 snap-center overflow-hidden" style="aspect-ratio: var(--pb-ratio, 20 / 7)"
            data-pb-slide role="group" aria-roledescription="slide"
            aria-label="{{ $loop->iteration }} dari {{ $pbBanners->count() }}">
            @if(!empty($banner->link) && $banner->link !== '#')
              <a href="{{ $banner->link }}" class="absolute inset-0 block">
                <img src="{{ $banner->image }}" alt="{{ $banner->name ?: 'Banner' }}"
                  class="absolute inset-0 h-full w-full object-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                  @if($loop->first) data-pb-first @endif>
              </a>
            @else
              <img src="{{ $banner->image }}" alt="{{ $banner->name ?: 'Banner' }}"
                class="absolute inset-0 h-full w-full object-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                @if($loop->first) data-pb-first @endif>
            @endif
          </div>
        @endforeach
      </div>
      @if($pbBanners->count() > 1)
        <button type="button"
          class="absolute left-3 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-selasih-900 shadow-lembut backdrop-blur transition hover:bg-white sm:flex"
          data-pb-prev aria-label="Banner sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button"
          class="absolute right-3 top-1/2 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-selasih-900 shadow-lembut backdrop-blur transition hover:bg-white sm:flex"
          data-pb-next aria-label="Banner berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
        <div
          class="absolute bottom-3 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-black/30 px-2.5 py-1.5 backdrop-blur">
          @foreach($pbBanners as $banner)
            <button type="button"
              class="h-2.5 w-2.5 rounded-full bg-white/50 transition-all aria-[current=true]:w-6 aria-[current=true]:bg-diraja-300"
              data-pb-dot aria-label="Tampilkan banner {{ $loop->iteration }}"></button>
          @endforeach
          <button type="button"
            class="ml-1 flex h-6 w-6 items-center justify-center rounded-full text-white hover:bg-white/20" data-pb-pause
            aria-pressed="false" aria-label="Jeda slide otomatis"><i class="fa-solid fa-pause text-xs"
              aria-hidden="true"></i></button>
        </div>
      @endif
    </div>
  </section>
@endif

{{-- ================= BERITA, PENGUMUMAN, AGENDA ================= --}}
<section class="mx-auto mt-16 grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
  <div class="lg:col-span-8">
    @include(get_view('partials.section-title'), ['title' => 'Berita Terkini', 'subtitle' => 'Kabar terbaru dari Pemerintah Kabupaten Bengkalis.', 'link' => url('berita'), 'linkText' => 'Semua berita'])

    @if($pbBerita->count())
      @php $pbHead = $pbBerita->first(); @endphp
      <article class="group relative overflow-hidden rounded-3xl bg-selasih-900 shadow-angkat">
        <div class="aspect-[16/10] sm:aspect-[16/8]">
          @if(!empty($pbHead->media))
            <img src="{{ $pbHead->thumbnail }}" alt="{{ $pbHead->title }}"
              class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
          @else
            <div class="motif-songket-terang h-full w-full bg-gradient-to-br from-selasih-700 to-selasih-900"></div>
          @endif
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-selasih-950/95 via-selasih-950/45 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7">
          <div class="flex flex-wrap items-center gap-2 text-xs text-selasih-100">
            @if($pbHead->category)<span
            class="rounded-full bg-diraja-400 px-2.5 py-0.5 font-semibold text-tinta">{{ $pbHead->category->name }}</span>@endif
            <span><i class="fa-regular fa-calendar mr-1"
                aria-hidden="true"></i>{{ $pbHead->created_at->translatedFormat('d F Y') }}</span>
          </div>
          <h3
            class="text-balance mt-2.5 font-display text-xl font-semibold leading-snug text-white sm:text-2xl lg:text-[1.7rem]">
            <a href="{{ $pbHead->link }}" class="after:absolute after:inset-0">{{ $pbHead->title }}</a>
          </h3>
          @if(!empty($pbHead->short_content))
            <p class="mt-2 line-clamp-2 hidden max-w-2xl text-[15px] text-selasih-50/85 sm:block">
              {{ $pbHead->short_content }}
            </p>
          @endif
        </div>
      </article>

      @if($pbBerita->count() > 1)
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
          @foreach($pbBerita->skip(1) as $row)
            <div class="rounded-2xl border border-pandan bg-white p-1.5 shadow-lembut">
              @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'compact'])
            </div>
          @endforeach
        </div>
      @endif
    @else
      @include(get_view('partials.empty'), ['message' => 'Belum ada berita.'])
    @endif
  </div>

  <aside class="space-y-8 lg:col-span-4" aria-label="Pengumuman dan agenda">
    <div class="overflow-hidden rounded-3xl border border-diraja-200 bg-diraja-50 shadow-lembut">
      <div class="flex items-center justify-between gap-3 bg-diraja-100/80 px-5 py-4">
        <h2 class="flex items-center gap-2 font-display text-xl font-semibold text-diraja-900">
          <span class="flex h-9 w-9 items-center justify-center rounded-full bg-diraja-400 text-tinta"><i
              class="fa-solid fa-bullhorn text-sm" aria-hidden="true"></i></span>
          Pengumuman
        </h2>
        <a href="{{ url('pengumuman') }}" class="text-sm font-semibold text-diraja-800 hover:underline">Semua</a>
      </div>
      <ul class="divide-y divide-diraja-200/70">
        @forelse($pbPengumuman as $row)
          <li>
            <a href="{{ $row->link }}" class="group flex gap-3 px-5 py-3.5 transition hover:bg-white/60">
              <span
                class="mt-0.5 shrink-0 rounded-lg bg-white px-2 py-1 text-center text-xs font-semibold leading-tight text-diraja-800 ring-1 ring-diraja-200">
                {{ $row->created_at->format('d') }}<br>{{ $row->created_at->translatedFormat('M') }}
              </span>
              <span
                class="line-clamp-3 text-[15px] font-medium leading-snug text-tinta group-hover:text-diraja-800">{{ $row->title }}</span>
            </a>
          </li>
        @empty
          <li class="px-5 py-6 text-center text-sm text-redup">Belum ada pengumuman.</li>
        @endforelse
      </ul>
    </div>

    @if($pbAgenda->count())
      <div>
        <div class="mb-4 flex items-center justify-between">
          <h2 class="flex items-center gap-2 font-display text-xl font-semibold text-selasih-900">
            <i class="fa-regular fa-calendar-check text-selasih-600" aria-hidden="true"></i> Agenda Kegiatan
          </h2>
          <a href="{{ url('event') }}" class="text-sm font-semibold text-selasih-700 hover:underline">Semua</a>
        </div>
        <ul class="space-y-3">
          @foreach($pbAgenda as $row)
            @php $tgl = $row->field('tanggal') ? \Carbon\Carbon::parse($row->field('tanggal')) : null; @endphp
            <li class="flex gap-4 rounded-2xl border border-pandan bg-white p-3.5 shadow-lembut">
              <div
                class="flex w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-selasih-700 py-2 text-white">
                <span class="text-xl font-bold leading-none">{{ $tgl ? $tgl->format('d') : '–' }}</span>
                <span
                  class="mt-1 text-[11px] uppercase tracking-wide text-selasih-100">{{ $tgl ? $tgl->translatedFormat('M Y') : '' }}</span>
              </div>
              <div class="min-w-0">
                <p class="line-clamp-2 font-semibold leading-snug text-tinta">{{ $row->title }}</p>
                @if($row->field('tempat') || $row->field('alamat'))
                  <p class="mt-1 line-clamp-1 text-sm text-redup"><i class="fa-solid fa-location-dot mr-1 text-diraja-500"
                      aria-hidden="true"></i>{{ $row->field('tempat') ?: $row->field('alamat') }}</p>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    @if($pbSideBanner)
      <a href="{{ $pbSideBanner->link ?: '#' }}" class="block overflow-hidden rounded-3xl shadow-lembut">
        <img src="{{ $pbSideBanner->image }}" alt="{{ $pbSideBanner->name ?: 'Banner' }}" class="block h-auto w-full"
          loading="lazy">
      </a>
    @endif
  </aside>
</section>

{{-- ================= STATISTIK ================= --}}
@if(count($pbStats))
  <section class="relative mt-20 overflow-hidden bg-selasih-800 py-14 text-white">
    <div class="motif-melayu-terang absolute inset-0 opacity-15" aria-hidden="true"></div>
    <div class="motif-rebung absolute inset-x-0 top-0 h-3 rotate-180 text-krem" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h2 class="sr-only">Bengkalis dalam angka</h2>
      @php $pbStatCols = [1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4'][count($pbStats)] ?? 'lg:grid-cols-4'; @endphp
      <div class="grid grid-cols-2 gap-4 {{ $pbStatCols }}">
        @foreach($pbStats as $s)
          <a href="{{ $s[3] }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
            <span class="flex items-center gap-2 text-sm text-selasih-100/85"><i class="{{ $s[2] }} text-diraja-300"
                aria-hidden="true"></i>{{ $s[0] }}</span>
            <span
              class="mt-2 block font-display text-4xl font-bold text-white">{{ number_format($s[1], 0, ',', '.') }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endif

{{-- ================= PERANGKAT DAERAH ================= --}}
@if($pbUnit->count())
  <section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8" data-pb-tabs aria-labelledby="pb-unit-title">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
      <div class="flex items-center gap-2.5">
        @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500'])
        <h2 id="pb-unit-title" class="font-display text-2xl font-semibold text-selasih-900 md:text-[1.9rem]">Perangkat
          Daerah</h2>
      </div>
      <a href="{{ url('kelurahan-desa') }}"
        class="inline-flex items-center gap-2 rounded-full border border-selasih-200 bg-white px-4 py-2 text-sm font-semibold text-selasih-800 hover:bg-selasih-50">
        <i class="fa-solid fa-house-flag text-xs" aria-hidden="true"></i> Kelurahan &amp; Desa
      </a>
    </div>
    <div role="tablist" aria-label="Kelompok perangkat daerah"
      class="scrollbar-none -mx-1 flex gap-2 overflow-x-auto px-1 pb-2">
      @foreach($pbUnit as $cat)
        <button type="button" role="tab" id="pb-ut-{{ $cat->slug }}" aria-controls="pb-up-{{ $cat->slug }}"
          aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}"
          class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2.5 text-sm font-semibold text-selasih-800 transition hover:border-selasih-300 aria-selected:border-selasih-700 aria-selected:bg-selasih-700 aria-selected:text-white">
          {{ $cat->name }}
        </button>
      @endforeach
    </div>

    @foreach($pbUnit as $cat)
      <div role="tabpanel" id="pb-up-{{ $cat->slug }}" aria-labelledby="pb-ut-{{ $cat->slug }}" class="mt-4"
        @unless($loop->first) hidden @endunless>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          @foreach($cat->posts->take(9) as $unit)
            @php
              $maps = clean_url((string) $unit->field('google_maps'));
              $web = clean_url((string) $unit->field('website'));
            @endphp
            <article
              class="relative overflow-hidden rounded-2xl border border-pandan bg-white p-5 shadow-lembut transition hover:-translate-y-0.5 hover:shadow-angkat">
              <i class="fa-solid fa-building-columns pointer-events-none absolute -bottom-4 -right-3 text-7xl text-selasih-50"
                aria-hidden="true"></i>
              <h3 class="relative font-semibold leading-snug text-selasih-900">
                <a href="{{ $unit->link }}" class="hover:text-selasih-700 hover:underline">{{ $unit->title }}</a>
              </h3>
              <ul class="relative mt-3 space-y-1.5 text-sm text-redup">
                @if($unit->field('alamat'))
                  <li class="flex gap-2"><i class="fa-solid fa-location-dot mt-1 w-4 text-selasih-500" aria-hidden="true"></i>
                    @if($maps && filter_var($maps, FILTER_VALIDATE_URL))
                      <a href="{{ $maps }}" target="_blank" rel="noopener"
                        class="hover:text-selasih-800 hover:underline">{{ $unit->field('alamat') }}</a>
                    @else
                      <span>{{ $unit->field('alamat') }}</span>
                    @endif
                  </li>
                @endif
                @if($unit->field('telp'))
                  <li class="flex gap-2"><i class="fa-solid fa-phone mt-1 w-4 text-selasih-500" aria-hidden="true"></i><a
                      href="tel:{{ preg_replace('/[^0-9+]/', '', $unit->field('telp')) }}"
                      class="hover:text-selasih-800">{{ $unit->field('telp') }}</a></li>
                @endif
                @if($web && filter_var($web, FILTER_VALIDATE_URL))
                  <li class="flex gap-2"><i class="fa-solid fa-globe mt-1 w-4 text-selasih-500" aria-hidden="true"></i><a
                      href="{{ $web }}" target="_blank" rel="noopener"
                      class="break-all text-selasih-700 hover:underline">{{ preg_replace('~^https?://~', '', rtrim($web, '/')) }}</a>
                  </li>
                @endif
              </ul>
            </article>
          @endforeach
        </div>
        @if($cat->posts->count() > 9)
          <div class="mt-5 text-center">
            <a href="{{ $cat->link }}"
              class="inline-flex items-center gap-2 rounded-full bg-selasih-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-selasih-800">Lihat
              semua {{ $cat->name }} <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
          </div>
        @endif
      </div>
    @endforeach
  </section>
@endif

{{-- ================= UNDUHAN & BANTUAN ================= --}}
<section class="mx-auto mt-16 grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
  @if($pbUnduhan->count())
    <div class="lg:col-span-7">
      @include(get_view('partials.section-title'), ['title' => 'Dokumen & Unduhan', 'link' => url('download'), 'linkText' => 'Semua dokumen'])
      <ul class="divide-y divide-pandan overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
        @foreach($pbUnduhan as $row)
          <li>
            <a href="{{ $row->link }}" class="group flex items-center gap-4 px-5 py-4 transition hover:bg-selasih-50">
              <span
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-bata-50 text-bata-500 ring-1 ring-bata-100"><i
                  class="fa-regular fa-file-lines text-lg" aria-hidden="true"></i></span>
              <span class="min-w-0 flex-1">
                <span
                  class="line-clamp-2 font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $row->title }}</span>
                <span
                  class="mt-0.5 block text-xs text-redup">{{ $row->created_at->translatedFormat('d F Y') }}{{ $row->category ? ' · ' . $row->category->name : '' }}</span>
              </span>
              <i class="fa-solid fa-download text-selasih-400 transition group-hover:text-selasih-700"
                aria-hidden="true"></i>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="{{ $pbUnduhan->count() ? 'lg:col-span-5' : 'lg:col-span-12' }}">
    <div
      class="relative h-full overflow-hidden rounded-3xl bg-gradient-to-br from-diraja-100 via-diraja-50 to-krem p-7 ring-1 ring-diraja-200 sm:p-8">
      <div class="motif-songket absolute inset-0 opacity-70" aria-hidden="true"></div>
      <div class="relative">
        @include(get_view('partials.ornamen'), ['class' => 'h-10 w-10 text-diraja-500'])
        <div>
          {{polling_form('polling_webbks')}}
        </div>
      </div>
    </div>
  </div>
</section>