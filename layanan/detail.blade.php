{{-- Detail satu layanan. Data: $detail. --}}
@php
  $pbUrl = clean_url((string) $detail->field('url'));
  $pbUrl = $pbUrl && filter_var($pbUrl, FILTER_VALIDATE_URL) ? $pbUrl : null;
  $pbInfo = array_filter([
      ['Jenis aplikasi', $detail->field('basis_aplikasi'), 'fa-solid fa-layer-group'],
      ['Versi', $detail->field('versi'), 'fa-solid fa-code-branch'],
      ['Pengembang', $detail->field('vendor'), 'fa-solid fa-screwdriver-wrench'],
      ['Kontak', $detail->field('kontak'), 'fa-solid fa-headset'],
  ], fn ($r) => !empty($r[1]));
  $pbOthers = $detail->category
      ? query()->index_sort_by_category('layanan')->firstWhere('id', $detail->category->id)?->posts->where('id', '!=', $detail->id)->take(6) ?? collect()
      : collect();
@endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'subtitle' => e($detail->description ?? ''),
  'crumbs' => array_values(array_filter([
      ['Layanan', url('layanan')],
      $detail->category ? [$detail->category->name, null] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    <div class="flex flex-col gap-5 rounded-3xl border border-pandan bg-white p-5 shadow-lembut sm:flex-row sm:items-center sm:p-6">
      <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl bg-selasih-50 ring-1 ring-selasih-100">
        @if(!empty($detail->media))
          <img src="{{ $detail->thumbnail }}" alt="" class="h-12 w-12 object-contain">
        @else
          <i class="fa-solid fa-hand-holding-heart text-3xl text-selasih-600" aria-hidden="true"></i>
        @endif
      </span>
      <div class="min-w-0 flex-1">
        <p class="text-sm text-redup">Dikelola oleh</p>
        @if($detail->parent)
          <a href="{{ $detail->parent->link }}" class="font-semibold text-selasih-800 hover:underline">{{ $detail->parent->title }}</a>
        @else
          <p class="font-semibold text-selasih-800">Pemerintah Kabupaten Bengkalis</p>
        @endif
      </div>
      @if($pbUrl)
        <a href="{{ $pbUrl }}" target="_blank" rel="noopener" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-diraja-400 px-6 font-semibold text-tinta shadow-lembut transition hover:bg-diraja-300">
          Buka layanan <i class="fa-solid fa-arrow-up-right-from-square text-sm" aria-hidden="true"></i>
        </a>
      @endif
    </div>

    @if(count($pbInfo))
      <dl class="mt-5 grid gap-3 sm:grid-cols-2">
        @foreach($pbInfo as $r)
          <div class="flex items-start gap-3 rounded-2xl border border-pandan bg-white px-4 py-3">
            <i class="{{ $r[2] }} mt-1 w-4 text-selasih-500" aria-hidden="true"></i>
            <div class="min-w-0">
              <dt class="text-xs text-redup">{{ $r[0] }}</dt>
              <dd class="break-words font-semibold text-tinta">{{ $r[1] }}</dd>
            </div>
          </div>
        @endforeach
      </dl>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <div class="konten mt-8">{!! $detail->content !!}</div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>

    @if($pbOthers->count())
      <section class="mt-12">
        <h2 class="mb-5 flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
          @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) Layanan lain di {{ $detail->category->name }}
        </h2>
        <div class="grid gap-3 sm:grid-cols-2">
          @foreach($pbOthers as $item)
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
  </article>

  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
