{{-- Baris dokumen yang dapat diunduh. Parameter: $row, $showCategory (opsional). --}}
@php
  $frFile = $row->field('file') ?: data_get($row->data->first(), 'file');
  $frHas = $frFile && media_exists($frFile);
  $frExt = $frHas ? strtoupper((string) media_extension($frFile)) : null;
  $frHref = $row->redirect_to ? $row->link : ($frHas ? media_download($frFile) : $row->link);
  $frExtra = max(0, $row->data->count() - ($row->field('file') ? 0 : 1));
@endphp
<li class="group relative flex flex-col gap-3 rounded-2xl border border-pandan bg-white p-4 shadow-lembut transition hover:border-selasih-200 hover:shadow-angkat sm:flex-row sm:items-center sm:gap-4">
  <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $frExt === 'PDF' ? 'bg-bata-50 text-bata-500 ring-bata-100' : 'bg-selasih-50 text-selasih-600 ring-selasih-100' }} ring-1">
    <i class="fa-regular {{ $frExt === 'PDF' ? 'fa-file-pdf' : (in_array($frExt, ['XLS', 'XLSX', 'CSV']) ? 'fa-file-excel' : (in_array($frExt, ['DOC', 'DOCX']) ? 'fa-file-word' : 'fa-file-lines')) }} text-xl" aria-hidden="true"></i>
  </span>
  <div class="min-w-0 flex-1">
    <h3 class="font-semibold leading-snug text-tinta">
      <a href="{{ $row->link }}" class="after:absolute after:inset-0 group-hover:text-selasih-700">{{ $row->title }}</a>
    </h3>
    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-redup">
      @if(!empty($showCategory) && $row->category)<span class="rounded-full bg-selasih-50 px-2 py-0.5 font-semibold text-selasih-700">{{ $row->category->name }}</span>@endif
      <span><i class="fa-regular fa-calendar mr-1" aria-hidden="true"></i>{{ $row->created_at->translatedFormat('d M Y') }}</span>
      @if($frHas)
        <span>{{ $frExt }} &middot; {{ media_size($frFile) }}</span>
        <span><i class="fa-solid fa-download mr-1" aria-hidden="true"></i>{{ media_hits($frFile) }}×</span>
      @endif
      @if($frExtra)<span>+{{ $frExtra }} berkas lain</span>@endif
    </p>
  </div>
  <a href="{{ $frHref }}" @if($frHas || $row->redirect_to) target="_blank" rel="noopener" @endif class="relative z-10 inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-selasih-700 px-4 text-sm font-semibold text-white transition hover:bg-selasih-800">
    <i class="fa-solid {{ $frHas ? 'fa-download' : 'fa-arrow-right' }}" aria-hidden="true"></i> {{ $frHas ? 'Unduh' : 'Lihat' }}
  </a>
</li>
