<!DOCTYPE html>
<html lang="id">

<head>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
  <link rel="stylesheet"
    href="{{ template_asset('assets/css/style.css') }}?v={{ @filemtime(public_path('template/' . template() . '/assets/css/style.css')) ?: '1' }}">
</head>
@php
  $pbLogo = get_option('icon') ?: get_option('logo');
  $pbMenu = get_menu('header');
  $pbPath = trim(request()->path(), '/');
  // Beranda: bilah atas & navigasi transparan di atas hero (video/gambar), jadi pekat saat di-scroll (lihat footer.blade.php).
  $pbOverlay = $pbPath === '';
  $pbActive = function ($url) use ($pbPath) {
    $p = trim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    if ($p === '' || $p === '#') {
      return $pbPath === '' && in_array(trim((string) $url), ['/', url('/')], true);
    }
    return $pbPath === $p || str_starts_with($pbPath, $p . '/');
  };
  $pbSocials = array_filter([
    ['facebook', 'fa-brands fa-facebook-f', 'Facebook'],
    ['instagram', 'fa-brands fa-instagram', 'Instagram'],
    ['youtube', 'fa-brands fa-youtube', 'YouTube'],
    ['tiktok', 'fa-brands fa-tiktok', 'TikTok'],
    ['twitter', 'fa-brands fa-x-twitter', 'X'],
  ], fn($s) => !empty(get_option($s[0])));
@endphp

<body class="min-h-screen">
  <a href="#konten"
    class="sr-only z-[60] rounded-lg bg-diraja-300 px-4 py-2 font-semibold text-tinta focus:not-sr-only focus:fixed focus:left-3 focus:top-3">Lewati
    ke konten utama</a>

  {{-- Bilah atas --}}
  {{-- Tinggi tetap h-10: dipakai --pb-head-h (input.css) untuk menaikkan hero beranda ke bawah navigasi. --}}
  <div
    class="hidden text-[13px] text-selasih-100 md:block {{ $pbOverlay ? 'relative z-40' : 'border-b border-white/10 bg-selasih-950' }}">
    <div class="mx-auto flex h-10 max-w-7xl items-center justify-between gap-4 whitespace-nowrap px-4 sm:px-6 lg:px-8">
      <div class="flex items-center gap-5">
        <span class="inline-flex items-center gap-2"><i class="fa-regular fa-calendar text-diraja-300"
            aria-hidden="true"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
        @if(get_option('telepon'))
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', get_option('telepon')) }}"
            class="inline-flex items-center gap-2 hover:text-white"><i class="fa-solid fa-phone text-diraja-300"
              aria-hidden="true"></i> {{ get_option('telepon') }}</a>
        @endif
        @if(get_option('email'))
          <a href="mailto:{{ get_option('email') }}" class="inline-flex items-center gap-2 hover:text-white"><i
              class="fa-regular fa-envelope text-diraja-300" aria-hidden="true"></i> {{ get_option('email') }}</a>
        @endif
      </div>
      @if($pbSocials)
        <div class="flex items-center gap-1">
          @foreach($pbSocials as $s)
            <a href="{{ get_option($s[0]) }}" target="_blank" rel="noopener"
              class="flex h-7 w-7 items-center justify-center rounded-full hover:bg-white/10 hover:text-white"
              aria-label="{{ $s[2] }}"><i class="{{ $s[1] }}" aria-hidden="true"></i></a>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  {{-- Kepala situs --}}
  <header id="pb-header" class="group/nav sticky top-0 z-40 transition-shadow" data-pb-header @if($pbOverlay)
  data-overlay="true" @endif>
    {{-- Latar pekat bermotif; disembunyikan selama data-overlay="true" (beranda, belum di-scroll). --}}
    <div
      class="latar-nav pointer-events-none absolute inset-0 -z-10 transition-opacity duration-300 group-data-[overlay=true]/nav:opacity-0"
      aria-hidden="true"></div>
    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:h-20 lg:px-8">
      <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3 rounded-lg"
        aria-label="Beranda Pemerintah Kabupaten Bengkalis">
        @if($pbLogo)
          <img src="{{ $pbLogo }}" alt="" class="h-11 w-auto shrink-0 lg:h-12" fetchpriority="high">
        @endif
        <span class="min-w-0 leading-tight">
          <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-diraja-300">Portal Resmi
            Pemerintah</span>
          <span class="block truncate font-display text-lg font-bold text-white lg:text-xl">Kabupaten Bengkalis</span>
        </span>
      </a>

      <nav class="hidden lg:block" aria-label="Menu utama">
        <ul class="flex items-center gap-0.5">
          @foreach($pbMenu as $menu)
            @php $subs = $menu->sub ?? null; @endphp
            @if(!empty($subs) && count($subs))
              <li class="group relative" data-pb-dropdown>
                <button type="button"
                  class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-[15px] font-semibold transition hover:bg-white/10 hover:text-white {{ collect($subs)->contains(fn($s) => $pbActive($s->url)) ? 'text-diraja-300' : 'text-selasih-50' }}"
                  aria-expanded="false" data-pb-dropdown-btn>
                  {{ $menu->name }}
                  <i class="fa-solid fa-chevron-down text-[10px] transition group-data-[open=true]:rotate-180"
                    aria-hidden="true"></i>
                </button>
                <div
                  class="invisible absolute left-0 top-full z-50 w-64 translate-y-2 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-[open=true]:visible group-data-[open=true]:translate-y-0 group-data-[open=true]:opacity-100">
                  <ul class="overflow-hidden rounded-2xl border border-pandan bg-white p-2 shadow-angkat">
                    @if(!empty($menu->url) && !in_array(trim($menu->url), ['#', '/#'], true))
                      <li><a href="{{ $menu->url }}"
                          class="block rounded-xl px-3.5 py-2.5 text-[15px] font-semibold text-selasih-800 hover:bg-selasih-50">Semua
                          {{ $menu->name }}</a></li>
                    @endif
                    @foreach($subs as $sub)
                      <li><a href="{{ $sub->url }}"
                          class="block rounded-xl px-3.5 py-2.5 text-[15px] transition hover:bg-selasih-50 hover:text-selasih-800 {{ $pbActive($sub->url) ? 'bg-selasih-50 font-semibold text-selasih-800' : 'text-tinta' }}">{{ $sub->name }}</a>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </li>
            @else
              <li><a href="{{ $menu->url }}"
                  class="inline-flex rounded-full px-3.5 py-2 text-[15px] font-semibold transition hover:bg-white/10 hover:text-white {{ $pbActive($menu->url) ? 'bg-white/15 text-diraja-200' : 'text-selasih-50' }}"
                  @if($pbActive($menu->url)) aria-current="page" @endif>{{ $menu->name }}</a></li>
            @endif
          @endforeach
        </ul>
      </nav>

      <div class="flex shrink-0 items-center gap-1.5">
        <button type="button"
          class="flex h-11 w-11 items-center justify-center rounded-full text-white transition hover:bg-white/10"
          aria-label="Cari" aria-controls="pb-search" aria-expanded="false" data-pb-open="pb-search">
          <i class="fa-solid fa-magnifying-glass text-lg" aria-hidden="true"></i>
        </button>
        <button type="button"
          class="flex h-11 w-11 items-center justify-center rounded-full bg-diraja-400 text-selasih-950 transition hover:bg-diraja-300 lg:hidden"
          aria-label="Buka menu" aria-controls="pb-drawer" aria-expanded="false" data-pb-open="pb-drawer">
          <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
        </button>
      </div>
    </div>
    {{-- Garis emas solid tipis 1px sebagai batas bawah navigasi (kilau di tengah, sedikit lebih gelap di tepi).
    Jika tingginya diubah, sesuaikan juga --pb-head-h di input.css. --}}
    <div
      class="h-px bg-gradient-to-r from-diraja-500 via-diraja-300 to-diraja-500 transition-opacity duration-300 group-data-[overlay=true]/nav:opacity-0"
      aria-hidden="true"></div>
  </header>

  {{-- Panel pencarian --}}
  <div id="pb-search" class="group fixed inset-0 z-50" data-state="closed" data-pb-layer hidden>
    <div
      class="absolute inset-0 bg-selasih-950/55 opacity-0 backdrop-blur-sm transition group-data-[state=open]:opacity-100"
      data-pb-close></div>
    <div
      class="relative mx-auto mt-[12vh] w-[min(42rem,calc(100%-2rem))] -translate-y-4 rounded-3xl bg-white p-5 opacity-0 shadow-angkat transition group-data-[state=open]:translate-y-0 group-data-[state=open]:opacity-100 sm:p-7"
      role="dialog" aria-modal="true" aria-labelledby="pb-search-title">
      <div class="flex items-center justify-between">
        <h2 id="pb-search-title" class="font-display text-xl font-semibold text-selasih-900">Cari informasi</h2>
        <button type="button" class="flex h-10 w-10 items-center justify-center rounded-full text-redup hover:bg-pandan"
          aria-label="Tutup pencarian" data-pb-close><i class="fa-solid fa-xmark text-lg"
            aria-hidden="true"></i></button>
      </div>
      <form action="{{ url('search') }}" method="get" class="mt-4" role="search">
        <label for="pb-search-input" class="sr-only">Kata kunci</label>
        <div
          class="flex items-center gap-2 rounded-2xl border-2 border-selasih-200 bg-krem px-4 focus-within:border-selasih-500">
          <i class="fa-solid fa-magnifying-glass text-redup" aria-hidden="true"></i>
          <input id="pb-search-input" type="search" name="keyword" required minlength="2"
            placeholder="Contoh: KTP, beasiswa, pengumuman CPNS"
            class="h-14 w-full bg-transparent text-base outline-none placeholder:text-redup/70" data-pb-autofocus>
          <button type="submit"
            class="shrink-0 rounded-xl bg-selasih-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-selasih-800">Cari</button>
        </div>
      </form>
      <div class="mt-4 flex flex-wrap gap-2 text-sm">
        <span class="py-1.5 text-redup">Populer:</span>
        @foreach(['Layanan', 'Pengumuman', 'Berita', 'Unduhan'] as $q)
          <a href="{{ url('search/' . str($q)->slug()) }}"
            class="rounded-full border border-pandan bg-krem px-3 py-1.5 text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">{{ $q }}</a>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Laci menu ponsel --}}
  <div id="pb-drawer" class="group fixed inset-0 z-50 lg:hidden" data-state="closed" data-pb-layer hidden>
    <div class="absolute inset-0 bg-selasih-950/55 opacity-0 transition group-data-[state=open]:opacity-100"
      data-pb-close></div>
    <div
      class="absolute inset-y-0 right-0 flex w-[min(22rem,88vw)] translate-x-full flex-col bg-krem shadow-angkat transition duration-300 group-data-[state=open]:translate-x-0"
      role="dialog" aria-modal="true" aria-label="Menu navigasi">
      <div class="latar-nav flex items-center justify-between border-b border-white/10 px-5 py-4">
        <span class="font-display text-lg font-semibold text-white">Menu</span>
        <button type="button"
          class="flex h-11 w-11 items-center justify-center rounded-full text-selasih-100 hover:bg-white/10"
          aria-label="Tutup menu" data-pb-close><i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i></button>
      </div>
      <nav class="flex-1 overflow-y-auto px-3 py-3" aria-label="Menu ponsel">
        <ul class="space-y-1">
          <li><a href="{{ url('/') }}"
              class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold {{ $pbPath === '' ? 'bg-selasih-100 text-selasih-800' : 'text-tinta hover:bg-selasih-50' }}"><i
                class="fa-solid fa-house w-5 text-center text-selasih-500" aria-hidden="true"></i> Beranda</a></li>
          @foreach($pbMenu as $menu)
            @php $subs = $menu->sub ?? null; @endphp
            @if(!empty($subs) && count($subs))
              <li>
                <details class="group/sub">
                  <summary
                    class="flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-3 font-semibold text-tinta hover:bg-selasih-50 [&::-webkit-details-marker]:hidden">
                    {{ $menu->name }}
                    <i class="fa-solid fa-chevron-down text-xs text-redup transition group-open/sub:rotate-180"
                      aria-hidden="true"></i>
                  </summary>
                  <ul class="mb-2 ml-3 mt-1 space-y-0.5 border-l-2 border-diraja-200 pl-3">
                    @if(!empty($menu->url) && !in_array(trim($menu->url), ['#', '/#'], true))
                      <li><a href="{{ $menu->url }}"
                          class="block rounded-lg px-3 py-2.5 text-[15px] font-semibold text-selasih-800 hover:bg-selasih-50">Semua
                          {{ $menu->name }}</a></li>
                    @endif
                    @foreach($subs as $sub)
                      <li><a href="{{ $sub->url }}"
                          class="block rounded-lg px-3 py-2.5 text-[15px] {{ $pbActive($sub->url) ? 'bg-selasih-50 font-semibold text-selasih-800' : 'text-tinta hover:bg-selasih-50' }}">{{ $sub->name }}</a>
                      </li>
                    @endforeach
                  </ul>
                </details>
              </li>
            @else
              <li><a href="{{ $menu->url }}"
                  class="block rounded-xl px-3 py-3 font-semibold {{ $pbActive($menu->url) ? 'bg-selasih-100 text-selasih-800' : 'text-tinta hover:bg-selasih-50' }}">{{ $menu->name }}</a>
              </li>
            @endif
          @endforeach
        </ul>
      </nav>
      <div class="border-t border-pandan px-5 py-4 text-sm text-redup">
        @if(get_option('telepon'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', get_option('telepon')) }}"
          class="flex items-center gap-2 py-1 hover:text-selasih-800"><i class="fa-solid fa-phone w-4 text-diraja-600"
        aria-hidden="true"></i> {{ get_option('telepon') }}</a>@endif
        @if(get_option('email'))<a href="mailto:{{ get_option('email') }}"
          class="flex items-center gap-2 py-1 hover:text-selasih-800"><i
            class="fa-regular fa-envelope w-4 text-diraja-600" aria-hidden="true"></i>
        {{ get_option('email') }}</a>@endif
        @if($pbSocials)
          <div class="mt-3 flex gap-2">
            @foreach($pbSocials as $s)
              <a href="{{ get_option($s[0]) }}" target="_blank" rel="noopener"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-selasih-700 shadow-lembut hover:bg-selasih-50"
                aria-label="{{ $s[2] }}"><i class="{{ $s[1] }}" aria-hidden="true"></i></a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

  <main id="konten" tabindex="-1" class="outline-none">