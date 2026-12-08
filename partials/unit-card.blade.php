{{-- Kartu unit kerja / desa. Parameter: $unit, $label (awalan judul, opsional). --}}
@php
  $ucMaps = clean_url((string) $unit->field('google_maps'));
  $ucWeb = clean_url((string) $unit->field('website'));
  $ucAlamat = $unit->field('alamat') ?: $unit->field('alamat_kantor');
@endphp
<article class="group relative flex gap-4 overflow-hidden rounded-2xl border border-pandan bg-white p-4 shadow-lembut transition hover:-translate-y-0.5 hover:shadow-angkat sm:p-5">
  <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-selasih-50 ring-1 ring-selasih-100">
    @if(!empty($unit->media))
      <img src="{{ $unit->thumbnail }}?size=small" alt="" class="h-full w-full object-cover" loading="lazy">
    @else
      <i class="fa-solid fa-building-columns text-xl text-selasih-600" aria-hidden="true"></i>
    @endif
  </span>
  <div class="min-w-0 flex-1">
    <h3 class="font-semibold leading-snug text-selasih-900">
      <a href="{{ $unit->link }}" class="after:absolute after:inset-0 group-hover:text-selasih-700">{{ !empty($label) ? $label . ' ' : '' }}{{ $unit->title }}</a>
    </h3>
    <ul class="relative z-10 mt-2 space-y-1 text-sm text-redup">
      @if($ucAlamat)
        <li class="flex gap-2"><i class="fa-solid fa-location-dot mt-1 w-3.5 text-selasih-500" aria-hidden="true"></i>
          @if($ucMaps && filter_var($ucMaps, FILTER_VALIDATE_URL))
            <a href="{{ $ucMaps }}" target="_blank" rel="noopener" class="hover:text-selasih-800 hover:underline">{{ $ucAlamat }}</a>
          @else
            <span>{{ $ucAlamat }}</span>
          @endif
        </li>
      @endif
      @if($unit->field('telp'))
        <li class="flex gap-2"><i class="fa-solid fa-phone mt-1 w-3.5 text-selasih-500" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $unit->field('telp')) }}" class="hover:text-selasih-800">{{ $unit->field('telp') }}</a></li>
      @endif
      @if($ucWeb && filter_var($ucWeb, FILTER_VALIDATE_URL))
        <li class="flex gap-2"><i class="fa-solid fa-globe mt-1 w-3.5 text-selasih-500" aria-hidden="true"></i><a href="{{ $ucWeb }}" target="_blank" rel="noopener" class="break-all text-selasih-700 hover:underline">{{ preg_replace('~^https?://~', '', rtrim($ucWeb, '/')) }}</a></li>
      @endif
    </ul>
  </div>
</article>
