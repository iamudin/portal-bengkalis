{{-- Judul bagian. Parameter: $title, $subtitle (opsional), $link & $linkText (opsional), $light (latar gelap). --}}
@php $light = $light ?? false; @endphp
<div class="mb-6 flex flex-wrap items-end justify-between gap-3 md:mb-8">
  <div class="max-w-2xl">
    <div class="flex items-center gap-2.5">
      @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 shrink-0 ' . ($light ? 'text-diraja-300' : 'text-diraja-500')])
      <h2 class="font-display text-2xl font-semibold tracking-tight md:text-[1.9rem] {{ $light ? 'text-white' : 'text-selasih-900' }}">{{ $title }}</h2>
    </div>
    @if(!empty($subtitle))
      <p class="mt-2 text-[15px] {{ $light ? 'text-selasih-100/85' : 'text-redup' }}">{{ $subtitle }}</p>
    @endif
  </div>
  @if(!empty($link))
    <a href="{{ $link }}" class="group inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition {{ $light ? 'border-white/25 text-white hover:bg-white/10' : 'border-selasih-200 bg-white text-selasih-800 hover:border-selasih-400 hover:bg-selasih-50' }}">
      {{ $linkText ?? 'Lihat semua' }}
      <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-0.5" aria-hidden="true"></i>
    </a>
  @endif
</div>
