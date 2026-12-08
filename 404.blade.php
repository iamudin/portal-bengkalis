<section class="relative overflow-hidden">
  <div class="motif-songket absolute inset-0 opacity-60" aria-hidden="true"></div>
  <div class="relative mx-auto flex min-h-[60vh] max-w-2xl flex-col items-center justify-center px-4 py-16 text-center">
    @include(get_view('partials.ornamen'), ['class' => 'h-16 w-16 text-diraja-400'])
    <p class="mt-4 font-display text-7xl font-bold text-selasih-800 sm:text-8xl">404</p>
    <h1 class="mt-3 font-display text-2xl font-semibold text-selasih-900">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-redup">Maaf, halaman yang Anda cari tidak tersedia, sudah dipindahkan, atau alamatnya salah ketik.</p>

    <form action="{{ url('search') }}" method="get" role="search" class="mt-8 w-full max-w-lg">
      <label for="pb-404-search" class="sr-only">Cari informasi</label>
      <div class="flex items-center gap-2 rounded-2xl border border-pandan bg-white p-2 shadow-lembut focus-within:ring-4 focus-within:ring-selasih-100">
        <i class="fa-solid fa-magnifying-glass pl-3 text-selasih-500" aria-hidden="true"></i>
        <input id="pb-404-search" type="search" name="keyword" required minlength="2" placeholder="Cari informasi…" class="h-12 min-w-0 flex-1 bg-transparent outline-none">
        <button type="submit" class="h-12 rounded-xl bg-selasih-700 px-5 font-semibold text-white hover:bg-selasih-800">Cari</button>
      </div>
    </form>

    <div class="mt-6 flex flex-wrap justify-center gap-3">
      <a href="{{ url('/') }}" class="inline-flex h-11 items-center gap-2 rounded-xl bg-diraja-400 px-5 font-semibold text-tinta hover:bg-diraja-300"><i class="fa-solid fa-house text-sm" aria-hidden="true"></i> Ke Beranda</a>
      <a href="{{ url('layanan') }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-selasih-200 bg-white px-5 font-semibold text-selasih-800 hover:bg-selasih-50">Lihat Layanan</a>
    </div>
  </div>
</section>
