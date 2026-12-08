{{-- Katalog layanan publik dengan pencarian dan filter kelompok. --}}
@php
  $pbGroups = query()->index_sort_by_category('layanan');
  $pbTotal = $pbGroups->sum(fn ($c) => $c->posts->count());
@endphp

@include(get_view('partials.page-head'), [
  'title' => 'Layanan Publik',
  'subtitle' => 'Temukan layanan digital Pemerintah Kabupaten Bengkalis. Ketik nama layanan atau pilih kelompoknya.',
  'icon' => 'fa-hand-holding-heart',
  'crumbs' => [['Layanan', null]],
])

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-pb-filter>
  <div class="sticky top-[5.1rem] lg:top-[5.6rem] z-20 -mx-4 mb-8 border-b border-pandan bg-krem/95 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border sm:bg-white/95 sm:px-5 sm:shadow-lembut">
    <label for="pb-layanan-cari" class="sr-only">Cari layanan</label>
    <div class="flex items-center gap-2 rounded-xl border border-pandan bg-white px-3 focus-within:border-selasih-400 focus-within:ring-2 focus-within:ring-selasih-200">
      <i class="fa-solid fa-magnifying-glass text-selasih-500" aria-hidden="true"></i>
      <input id="pb-layanan-cari" type="search" placeholder="Contoh: perizinan, kesehatan, pajak…" autocomplete="off" class="h-12 min-w-0 flex-1 bg-transparent outline-none placeholder:text-redup/70" data-pb-filter-input>
      <span class="shrink-0 text-sm text-redup"><span data-pb-filter-count>{{ $pbTotal }}</span> layanan</span>
    </div>
    @if($pbGroups->count() > 1)
      <div class="scrollbar-none -mx-1 mt-3 flex gap-2 overflow-x-auto px-1" role="group" aria-label="Kelompok layanan">
        <button type="button" data-pb-filter-btn="all" aria-pressed="true" class="shrink-0 rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">Semua</button>
        @foreach($pbGroups as $cat)
          <button type="button" data-pb-filter-btn="{{ $cat->slug }}" aria-pressed="false" class="shrink-0 whitespace-nowrap rounded-full border border-pandan bg-white px-4 py-2 text-sm font-semibold text-selasih-800 aria-pressed:border-selasih-700 aria-pressed:bg-selasih-700 aria-pressed:text-white">{{ $cat->name }}</button>
        @endforeach
      </div>
    @endif
  </div>

  @forelse($pbGroups as $cat)
    <section class="mb-12" data-pb-filter-group aria-labelledby="pb-lg-{{ $cat->slug }}">
      <h2 id="pb-lg-{{ $cat->slug }}" class="mb-5 flex items-center gap-2.5 font-display text-2xl font-semibold text-selasih-900">
        @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) {{ $cat->name }}
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($cat->posts as $item)
          <a href="{{ $item->link }}" data-pb-filter-item data-group="{{ $cat->slug }}" data-text="{{ $item->title }} {{ $item->description }} {{ $cat->name }}" class="group flex items-start gap-4 rounded-2xl border border-pandan bg-white p-4 shadow-lembut transition hover:-translate-y-0.5 hover:border-selasih-200 hover:shadow-angkat">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-selasih-50 ring-1 ring-selasih-100">
              @if(!empty($item->media))
                <img src="{{ $item->thumbnail }}?size=small" alt="" class="h-9 w-9 object-contain" loading="lazy">
              @else
                <i class="fa-solid fa-hand-holding-heart text-xl text-selasih-600" aria-hidden="true"></i>
              @endif
            </span>
            <span class="min-w-0">
              <span class="block font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $item->title }}</span>
              @if(!empty($item->description))
                <span class="mt-1 line-clamp-2 block text-sm text-redup">{{ $item->description }}</span>
              @endif
              @if($item->field('basis_aplikasi'))
                <span class="mt-2 inline-block rounded-full bg-diraja-50 px-2 py-0.5 text-xs font-semibold text-diraja-800 ring-1 ring-diraja-200">{{ $item->field('basis_aplikasi') }}</span>
              @endif
            </span>
          </a>
        @endforeach
      </div>
    </section>
  @empty
    @include(get_view('partials.empty'), ['message' => 'Belum ada layanan yang diterbitkan.'])
  @endforelse

  <div data-pb-filter-empty hidden>
    @include(get_view('partials.empty'), ['message' => 'Layanan tidak ditemukan.', 'hint' => 'Coba kata kunci lain atau pilih kelompok "Semua".'])
  </div>
</div>
