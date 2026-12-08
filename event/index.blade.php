{{-- Agenda kegiatan. Data: $index. --}}
@include(get_view('partials.page-head'), [
  'title' => 'Agenda Kegiatan',
  'subtitle' => 'Jadwal kegiatan dan acara Pemerintah Kabupaten Bengkalis.',
  'icon' => 'fa-calendar-check',
  'crumbs' => [['Agenda', null]],
])

<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
  @if(count($index))
    <ol class="relative space-y-4 border-l-2 border-dashed border-selasih-200 pl-6 sm:pl-8">
      @foreach($index as $row)
        @php
          $tgl = $row->field('tanggal') ? \Carbon\Carbon::parse($row->field('tanggal')) : null;
          $akanDatang = $tgl && $tgl->endOfDay()->isFuture();
        @endphp
        <li class="relative">
          <span class="absolute -left-[2.06rem] top-6 h-4 w-4 rounded-full border-4 border-krem {{ $akanDatang ? 'bg-diraja-400' : 'bg-selasih-300' }} sm:-left-[2.56rem]" aria-hidden="true"></span>
          <article class="flex flex-col gap-4 rounded-2xl border border-pandan bg-white p-4 shadow-lembut sm:flex-row sm:p-5">
            <div class="flex w-full shrink-0 items-center gap-3 sm:w-20 sm:flex-col sm:justify-center sm:gap-0 sm:rounded-xl sm:py-3 {{ $akanDatang ? 'sm:bg-selasih-700 sm:text-white' : 'sm:bg-pandan sm:text-selasih-800' }}">
              <span class="font-display text-3xl font-bold leading-none">{{ $tgl ? $tgl->format('d') : '–' }}</span>
              <span class="text-sm uppercase tracking-wide sm:mt-1 sm:text-xs">{{ $tgl ? $tgl->translatedFormat('M Y') : '' }}</span>
            </div>
            <div class="min-w-0 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                @if($akanDatang)<span class="rounded-full bg-diraja-100 px-2.5 py-0.5 text-xs font-semibold text-diraja-800">Akan datang</span>@else<span class="rounded-full bg-pandan px-2.5 py-0.5 text-xs font-semibold text-redup">Selesai</span>@endif
                @if($tgl)<span class="text-xs text-redup">{{ $tgl->translatedFormat('l') }}</span>@endif
              </div>
              <h2 class="mt-1.5 font-display text-lg font-semibold leading-snug text-selasih-900">{{ $row->title }}</h2>
              <ul class="mt-2 space-y-1 text-sm text-redup">
                @if($row->field('tempat'))<li><i class="fa-solid fa-location-dot mr-1.5 w-3.5 text-selasih-500" aria-hidden="true"></i>{{ $row->field('tempat') }}</li>@endif
                @if($row->field('alamat'))<li><i class="fa-solid fa-map mr-1.5 w-3.5 text-selasih-500" aria-hidden="true"></i>{{ $row->field('alamat') }}</li>@endif
                @if($row->parent)<li><i class="fa-solid fa-building-columns mr-1.5 w-3.5 text-selasih-500" aria-hidden="true"></i>{{ $row->parent->title }}</li>@endif
              </ul>
              @if(!empty($row->short_content))
                <p class="mt-2 line-clamp-3 text-[15px] text-tinta/80">{{ $row->short_content }}</p>
              @endif
            </div>
          </article>
        </li>
      @endforeach
    </ol>
    @if($index instanceof \Illuminate\Contracts\Pagination\Paginator)
      {{ $index->links(get_view('partials.pagination')) }}
    @endif
  @else
    @include(get_view('partials.empty'), ['message' => 'Belum ada agenda kegiatan.'])
  @endif
</div>
