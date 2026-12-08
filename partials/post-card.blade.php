{{-- Kartu tulisan. Parameter: $row, $variant ('grid' | 'list' | 'compact'), $showType (tampilkan nama modul). --}}
@php
  $variant = $variant ?? 'grid';
  $hasImage = !empty($row->media);
  $typeTitle = !empty($showType) ? (get_module($row->type)->title ?? null) : ($row->category->name ?? null);
  $date = $row->created_at ? $row->created_at->translatedFormat('d M Y') : null;
@endphp

@if($variant === 'compact')
  <a href="{{ $row->link }}" class="group flex gap-3 rounded-xl p-2 transition hover:bg-selasih-50">
    @if($hasImage)
      <img src="{{ $row->thumbnail }}?size=small" alt="{{ $row->title }}" class="h-16 w-20 shrink-0 rounded-lg object-cover">
    @endif
    <span class="min-w-0">
      <span class="line-clamp-2 text-[15px] font-semibold leading-snug text-tinta group-hover:text-selasih-700">{{ $row->title }}</span>
      @if($date)<span class="mt-1 block text-xs text-redup">{{ $date }}</span>@endif
    </span>
  </a>
@elseif($variant === 'list')
  <article class="group relative flex flex-col gap-4 rounded-2xl border border-pandan bg-white p-3 shadow-lembut transition hover:-translate-y-0.5 hover:shadow-angkat sm:flex-row sm:p-4">
    @if($hasImage)
      <div class="aspect-[16/10] shrink-0 overflow-hidden rounded-xl bg-pandan sm:w-56">
        <img src="{{ $row->thumbnail }}?size=small" alt="{{ $row->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
      </div>
    @endif
    <div class="flex min-w-0 flex-1 flex-col">
      <div class="flex flex-wrap items-center gap-2 text-xs text-redup">
        @if($typeTitle)<span class="rounded-full bg-selasih-50 px-2.5 py-0.5 font-semibold text-selasih-700">{{ $typeTitle }}</span>@endif
        @if($date)<span><i class="fa-regular fa-calendar mr-1" aria-hidden="true"></i>{{ $date }}</span>@endif
      </div>
      <h3 class="mt-2 font-display text-lg font-semibold leading-snug text-selasih-900">
        <a href="{{ $row->link }}" class="after:absolute after:inset-0 group-hover:text-selasih-700">{{ $row->title }}</a>
      </h3>
      @if(!empty($row->short_content))
        <p class="mt-1.5 line-clamp-2 text-[15px] text-redup">{{ $row->short_content }}</p>
      @endif
    </div>
  </article>
@else
  <article class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-pandan bg-white shadow-lembut transition hover:-translate-y-1 hover:shadow-angkat">
    <div class="aspect-[16/10] overflow-hidden bg-pandan">
      @if($hasImage)
        <img src="{{ $row->thumbnail }}?size=small" alt="{{ $row->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
      @else
        <div class="motif-songket flex h-full w-full items-center justify-center bg-selasih-50">
          @include(get_view('partials.ornamen'), ['class' => 'h-12 w-12 text-selasih-300'])
        </div>
      @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
      <div class="flex flex-wrap items-center gap-2 text-xs text-redup">
        @if($typeTitle)<span class="rounded-full bg-selasih-50 px-2.5 py-0.5 font-semibold text-selasih-700">{{ $typeTitle }}</span>@endif
        @if($date)<span><i class="fa-regular fa-calendar mr-1" aria-hidden="true"></i>{{ $date }}</span>@endif
      </div>
      <h3 class="mt-2.5 line-clamp-3 font-display text-lg font-semibold leading-snug text-selasih-900">
        <a href="{{ $row->link }}" class="after:absolute after:inset-0 group-hover:text-selasih-700">{{ $row->title }}</a>
      </h3>
      @if(!empty($row->short_content))
        <p class="mt-2 line-clamp-2 text-[15px] text-redup">{{ $row->short_content }}</p>
      @endif
      <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-selasih-700">
        Baca selengkapnya <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1" aria-hidden="true"></i>
      </span>
    </div>
  </article>
@endif
