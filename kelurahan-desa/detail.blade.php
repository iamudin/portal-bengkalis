{{-- Profil kelurahan/desa. Data: $detail. --}}
@php
  $pbWeb = clean_url((string) $detail->field('website'));
  $pbWeb = $pbWeb && filter_var($pbWeb, FILTER_VALIDATE_URL) ? $pbWeb : null;
  $pbSurvei = clean_url((string) $detail->field('link_survei'));
  $pbJenis = $detail->category->name ?? 'Desa';
  $pbInfo = [
      ['Kecamatan', $detail->parent?->title, 'fa-solid fa-map-location-dot', $detail->parent?->link],
      ['Alamat kantor', $detail->field('alamat_kantor'), 'fa-solid fa-location-dot', null],
      ['Telepon', $detail->field('telp'), 'fa-solid fa-phone', $detail->field('telp') ? 'tel:' . preg_replace('/[^0-9+]/', '', $detail->field('telp')) : null],
      ['Email', $detail->field('email'), 'fa-regular fa-envelope', $detail->field('email') ? 'mailto:' . $detail->field('email') : null],
      ['Situs web', $pbWeb ? preg_replace('~^https?://~', '', rtrim($pbWeb, '/')) : null, 'fa-solid fa-globe', $pbWeb],
  ];
@endphp

@include(get_view('partials.page-head'), [
  'title' => $pbJenis . ' ' . $detail->title,
  'icon' => 'fa-house-flag',
  'crumbs' => array_values(array_filter([
      ['Kelurahan & Desa', url('kelurahan-desa')],
      $detail->parent ? [$detail->parent->title, $detail->parent->link] : null,
      [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    <dl class="overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
      @foreach($pbInfo as $r)
        <div class="flex flex-col gap-1 border-b border-pandan px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:gap-4">
          <dt class="flex items-center gap-2 text-sm text-redup sm:w-44 sm:shrink-0"><i class="{{ $r[2] }} w-4 text-selasih-500" aria-hidden="true"></i>{{ $r[0] }}</dt>
          <dd class="min-w-0 break-words font-semibold text-tinta">
            @if(empty($r[1]))
              <span class="font-normal text-redup">Belum tersedia</span>
            @elseif($r[3])
              <a href="{{ $r[3] }}" @if(str_starts_with($r[3], 'http')) target="_blank" rel="noopener" @endif class="text-selasih-700 hover:underline">{{ $r[1] }}</a>
            @else
              {{ $r[1] }}
            @endif
          </dd>
        </div>
      @endforeach
    </dl>

    <div class="mt-5 flex flex-wrap gap-3">
      @if($pbWeb)
        <a href="{{ $pbWeb }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl bg-selasih-700 px-5 text-sm font-semibold text-white hover:bg-selasih-800"><i class="fa-solid fa-globe" aria-hidden="true"></i> Kunjungi situs {{ strtolower($pbJenis) }}</a>
      @endif
      @if($pbSurvei && filter_var($pbSurvei, FILTER_VALIDATE_URL))
        <a href="{{ $pbSurvei }}" target="_blank" rel="noopener" class="inline-flex h-11 items-center gap-2 rounded-xl bg-diraja-400 px-5 text-sm font-semibold text-tinta hover:bg-diraja-300"><i class="fa-regular fa-face-smile" aria-hidden="true"></i> Isi Survei Kepuasan</a>
      @endif
    </div>

    @if($pbWeb)
      <details class="group mt-6 overflow-hidden rounded-3xl border border-pandan bg-white">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-semibold text-selasih-900 hover:bg-selasih-50">
          <span><i class="fa-regular fa-window-maximize mr-2 text-selasih-500" aria-hidden="true"></i>Pratinjau situs {{ strtolower($pbJenis) }}</span>
          <i class="fa-solid fa-chevron-down text-sm transition group-open:rotate-180" aria-hidden="true"></i>
        </summary>
        <iframe src="{{ $pbWeb }}" title="Pratinjau situs {{ $detail->title }}" loading="lazy" class="h-[32rem] w-full border-t border-pandan"></iframe>
      </details>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <div class="konten mt-8">{!! $detail->content !!}</div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>

  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>
