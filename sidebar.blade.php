{{-- Sidebar halaman dalam. Parameter: $exclude (id tulisan yang tidak ditampilkan, opsional). --}}
@php
  $sbBerita = query()->index_limit('berita', 6)->where('id', '!=', $exclude ?? 0)->take(5);
  $sbPengumuman = query()->index_limit('pengumuman', 3);
  $sbBanners = collect(get_banner('sidebar', 3));
@endphp
<aside class="space-y-6 lg:sticky lg:top-28 lg:self-start" aria-label="Informasi tambahan">
  <form action="{{ url('search') }}" method="get" role="search" class="rounded-2xl border border-pandan bg-white p-4 shadow-lembut">
    <label for="pb-side-search" class="text-sm font-semibold text-selasih-900">Cari di portal</label>
    <div class="mt-2 flex items-center gap-2 rounded-xl border border-pandan bg-krem px-3 focus-within:border-selasih-400 focus-within:ring-2 focus-within:ring-selasih-200">
      <i class="fa-solid fa-magnifying-glass text-selasih-500" aria-hidden="true"></i>
      <input id="pb-side-search" type="search" name="keyword" required minlength="2" placeholder="Kata kunci…" class="h-11 min-w-0 flex-1 bg-transparent text-[15px] outline-none placeholder:text-redup/70">
      <button type="submit" class="sr-only">Cari</button>
    </div>
  </form>

  @if($sbPengumuman->count())
    <section class="overflow-hidden rounded-2xl border border-diraja-200 bg-diraja-50 shadow-lembut">
      <h2 class="flex items-center gap-2 bg-diraja-100/80 px-4 py-3 font-display text-lg font-semibold text-diraja-900">
        <i class="fa-solid fa-bullhorn text-sm text-diraja-600" aria-hidden="true"></i> Pengumuman
      </h2>
      <ul class="divide-y divide-diraja-200/70">
        @foreach($sbPengumuman as $row)
          <li><a href="{{ $row->link }}" class="block px-4 py-3 text-[15px] leading-snug text-tinta hover:bg-white/60 hover:text-diraja-800">{{ $row->title }}<span class="mt-0.5 block text-xs text-redup">{{ $row->created_at->translatedFormat('d M Y') }}</span></a></li>
        @endforeach
      </ul>
    </section>
  @endif

  @if($sbBerita->count())
    <section class="rounded-2xl border border-pandan bg-white p-3 shadow-lembut">
      <h2 class="flex items-center gap-2 px-2 pb-2 pt-1 font-display text-lg font-semibold text-selasih-900">
        @include(get_view('partials.ornamen'), ['class' => 'h-5 w-5 text-diraja-500']) Berita Terbaru
      </h2>
      <div class="space-y-1">
        @foreach($sbBerita as $row)
          @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'compact'])
        @endforeach
      </div>
      <a href="{{ url('berita') }}" class="mt-2 block rounded-xl px-2 py-2 text-center text-sm font-semibold text-selasih-700 hover:bg-selasih-50">Lihat semua berita</a>
    </section>
  @endif

  @foreach($sbBanners as $banner)
    <a href="{{ $banner->link ?: '#' }}" class="block overflow-hidden rounded-2xl shadow-lembut">
      <img src="{{ $banner->image }}" alt="{{ $banner->name ?: 'Banner' }}" class="block h-auto w-full" loading="lazy">
    </a>
  @endforeach

  <section class="relative overflow-hidden rounded-2xl bg-selasih-800 p-5 text-white">
    <div class="motif-songket-terang absolute inset-0" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="font-display text-lg font-semibold">Layanan Publik</h2>
      <p class="mt-1 text-sm text-selasih-100/85">Akses layanan digital Pemerintah Kabupaten Bengkalis.</p>
      <a href="{{ url('layanan') }}" class="mt-4 inline-flex h-11 items-center gap-2 rounded-xl bg-diraja-400 px-4 text-sm font-semibold text-tinta hover:bg-diraja-300">Buka layanan <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
    </div>
  </section>
</aside>
