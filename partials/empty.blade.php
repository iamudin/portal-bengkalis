{{-- Keadaan kosong. Parameter: $message (opsional), $hint (opsional). --}}
<div class="rounded-2xl border border-dashed border-selasih-200 bg-white/70 px-6 py-12 text-center">
  @include(get_view('partials.ornamen'), ['class' => 'mx-auto h-10 w-10 text-selasih-300'])
  <p class="mt-3 font-semibold text-selasih-900">{{ $message ?? 'Belum ada data untuk ditampilkan.' }}</p>
  @if(!empty($hint))<p class="mt-1 text-sm text-redup">{{ $hint }}</p>@endif
</div>
