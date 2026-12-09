{{-- Detail dokumen unduhan dengan pratinjau. Data: $detail. --}}
@php
  $pbFiles = collect();
  if ($detail->field('file'))
    $pbFiles->push((object) ['file' => $detail->field('file'), 'name' => $detail->title]);
  foreach ($detail->data as $r) {
    if (data_get($r, 'file'))
      $pbFiles->push((object) ['file' => data_get($r, 'file'), 'name' => data_get($r, 'nama_file') ?: basename((string) data_get($r, 'file'))]);
  }
  $pbFiles = $pbFiles->filter(fn($f) => media_exists($f->file))->values();
  $pbMain = $pbFiles->first();

  // "Unit Terkait" dokumen ini; unit yang belum terbit tidak ditautkan.
  $pbUnit = $detail->parent;
  $pbUnit = $pbUnit && $pbUnit->type === 'unit-kerja' && $pbUnit->status === 'publish' ? $pbUnit : null;
@endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'icon' => 'fa-file-arrow-down',
  'crumbs' => array_values(array_filter([
    $detail->type === 'download' ? ['Unduhan', url('download')] : [get_module($detail->type)->title ?? 'Dokumen', url($detail->type)],
    $detail->type === 'sakip' && $detail->parent ? [$detail->parent->title, url('sakip/unit-kerja/' . $detail->parent->slug)] : null,
    $detail->category ? [$detail->category->name, url($detail->category->url)] : null,
    [$detail->title, null],
  ])),
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    @if($pbFiles->count())
      <ul class="space-y-3">
        @foreach($pbFiles as $f)
          @php $ext = strtoupper((string) media_extension($f->file)); @endphp
          <li
            class="flex flex-col gap-3 rounded-2xl border border-pandan bg-white p-4 shadow-lembut sm:flex-row sm:items-center">
            <span
              class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $ext === 'PDF' ? 'bg-bata-50 text-bata-500' : 'bg-selasih-50 text-selasih-600' }}"><i
                class="fa-regular {{ $ext === 'PDF' ? 'fa-file-pdf' : 'fa-file-lines' }} text-xl"
                aria-hidden="true"></i></span>
            <div class="min-w-0 flex-1">
              <p class="break-words font-semibold text-tinta">{{ $f->name }}</p>
              <p class="mt-0.5 text-xs text-redup">{{ $ext }} &middot; {{ media_size($f->file) }} &middot; diunduh
                {{ media_hits($f->file) }}×
              </p>
            </div>
            <a href="{{ media_download($f->file) }}" target="_blank" rel="noopener"
              class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-diraja-400 px-5 text-sm font-semibold text-tinta hover:bg-diraja-300"><i
                class="fa-solid fa-download" aria-hidden="true"></i> Unduh</a>
          </li>
        @endforeach
      </ul>
    @else
      @include(get_view('partials.empty'), ['message' => 'Berkas belum tersedia.', 'hint' => 'Silakan hubungi admin bila Anda membutuhkan dokumen ini.'])
    @endif

    @if($pbUnit)
      <section class="mt-6" aria-labelledby="pb-unit-terkait">
        <h2 id="pb-unit-terkait" class="mb-3 flex items-center gap-2 font-display text-lg font-semibold text-selasih-900">
          @include(get_view('partials.ornamen'), ['class' => 'h-5 w-5 text-diraja-500']) Unit kerja terkait
        </h2>
        @include(get_view('partials.unit-card'), ['unit' => $pbUnit])
      </section>
    @endif

    @if($pbMain)
      <div class="mt-6 overflow-hidden rounded-3xl border border-pandan bg-white shadow-lembut">
        <p class="border-b border-pandan px-5 py-3 text-sm font-semibold text-selasih-900"><i
            class="fa-regular fa-eye mr-2 text-selasih-500" aria-hidden="true"></i>Pratinjau</p>
        <div class="relative h-[90vh] min-h-[24rem]
                              [&_iframe]:absolute [&_iframe]:inset-0 [&_iframe]:!h-full [&_iframe]:!w-full
                              [&_embed]:absolute  [&_embed]:inset-0  [&_embed]:!h-full  [&_embed]:!w-full
                              [&_object]:absolute [&_object]:inset-0 [&_object]:!h-full [&_object]:!w-full">
          {!! media_viewer($pbMain->file) !!}
        </div>
      </div>
    @endif

    @if(trim(strip_tags((string) $detail->content)) !== '')
      <div class="konten mt-8">{!! $detail->content !!}</div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500"
          aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>
  </article>
  <div class="lg:col-span-4">
    @include(get_view('sidebar'))
  </div>
</div>