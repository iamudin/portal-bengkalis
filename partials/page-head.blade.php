{{-- Kepala halaman dalam. Parameter: $title, $crumbs [[label, url|null], ...], $subtitle (opsional), $icon (opsional, kelas Font Awesome). --}}
{{-- Gradasi dari hijau navigasi (selasih-950) + motif Melayu yang sama dengan navigasi agar keduanya menyatu. --}}
<section class="relative overflow-hidden bg-gradient-to-b from-selasih-950 to-selasih-800 text-white">
  <div class="motif-melayu-terang absolute inset-0 opacity-15" aria-hidden="true"></div>
  <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-diraja-400/15 blur-3xl" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-7xl px-4 pb-12 pt-8 sm:px-6 md:pb-14 md:pt-10 lg:px-8">
    <nav aria-label="Breadcrumb" class="mb-4">
      <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-selasih-100/85">
        <li><a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded hover:text-white"><i class="fa-solid fa-house text-xs" aria-hidden="true"></i> Beranda</a></li>
        @foreach(($crumbs ?? []) as $crumb)
          <li aria-hidden="true" class="text-diraja-300/70">/</li>
          <li>
            @if(!empty($crumb[1]) && !$loop->last)
              <a href="{{ $crumb[1] }}" class="rounded hover:text-white">{{ $crumb[0] }}</a>
            @else
              <span aria-current="page" class="text-white">{{ \Illuminate\Support\Str::limit($crumb[0], 60) }}</span>
            @endif
          </li>
        @endforeach
      </ol>
    </nav>
    <div class="flex items-start gap-4">
      @if(!empty($icon))
        <span class="mt-1 hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-xl text-diraja-200 ring-1 ring-white/15 sm:flex"><i class="fa {{ $icon }}" aria-hidden="true"></i></span>
      @endif
      <div class="min-w-0">
        <h1 class="font-display text-[1.75rem] font-semibold leading-tight tracking-tight text-balance md:text-4xl">{{ $title }}</h1>
        @if(!empty($subtitle))
          <p class="mt-2 max-w-3xl text-[15px] text-selasih-100/85 md:text-base">{!! $subtitle !!}</p>
        @endif
      </div>
    </div>
  </div>
  <div class="motif-rebung h-3 text-krem" aria-hidden="true"></div>
</section>
