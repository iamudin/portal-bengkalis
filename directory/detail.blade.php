{{-- Detail direktori. Data: $detail. --}}
@php $pbModule = get_module($detail->type); @endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'icon' => $pbModule->icon ?? 'fa-address-book',
  'crumbs' => array_values(array_filter([
      [$pbModule->title ?? 'Direktori', url($detail->type)],
      $detail->category ? [$detail->category->name, url($detail->category->url)] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    @if($detail->field('lokasi'))
      <div class="flex items-start gap-3 rounded-2xl border border-pandan bg-white px-5 py-4 shadow-lembut">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-selasih-50 text-selasih-600"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
        <div>
          <p class="text-xs text-redup">Lokasi</p>
          <p class="font-semibold text-tinta">{{ $detail->field('lokasi') }}</p>
          <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($detail->field('lokasi')) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 text-sm font-semibold text-selasih-700 hover:underline">Buka di peta <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
        </div>
      </div>
    @endif

    @if(!empty($detail->media))
      <figure class="mt-6 overflow-hidden rounded-3xl bg-pandan shadow-lembut">
        <img src="{{ $detail->thumbnail }}" alt="{{ $detail->title }}" class="h-auto w-full">
      </figure>
    @endif

    <div class="konten mt-8">{!! $detail->content !!}</div>

    <div class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>
  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
