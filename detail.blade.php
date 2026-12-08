{{-- Detail tulisan umum (berita, pengumuman, halaman, dll). Data: $detail. --}}
@php
  $pbModule = get_module($detail->type);
  $pbIsPage = $detail->type === 'page';
  $pbCrumbs = [];
  if (!$pbIsPage && $pbModule) $pbCrumbs[] = [$pbModule->title, url($detail->type)];
  if (!$pbIsPage && $detail->category) $pbCrumbs[] = [$detail->category->name, url($detail->category->url)];
  $pbCrumbs[] = [$detail->title, null];
  $pbRelated = $pbIsPage ? collect() : query()->index_limit($detail->type, 4)->where('id', '!=', $detail->id)->take(3);
  $pbTags = method_exists($detail, 'tags') ? $detail->tags : collect();
@endphp

@include(get_view('partials.page-head'), [
  'title' => $detail->title,
  'crumbs' => $pbCrumbs,
])

<div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
  <article class="min-w-0 lg:col-span-8">
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-pandan pb-5 text-sm text-redup">
      @if($pbIsPage)
        <span><i class="fa-regular fa-clock mr-1.5 text-selasih-500" aria-hidden="true"></i>Diperbarui {{ $detail->updated_at ? $detail->updated_at->translatedFormat('d F Y') : $detail->created_at->translatedFormat('d F Y') }}</span>
      @else
        <span><i class="fa-regular fa-calendar mr-1.5 text-selasih-500" aria-hidden="true"></i>{{ $detail->created_at->translatedFormat('l, d F Y') }}</span>
        @if($detail->user)<span><i class="fa-regular fa-user mr-1.5 text-selasih-500" aria-hidden="true"></i>{{ $detail->user->name }}</span>@endif
        @if($detail->category)<a href="{{ url($detail->category->url) }}" class="rounded-full bg-selasih-50 px-2.5 py-0.5 font-semibold text-selasih-700 hover:bg-selasih-100">{{ $detail->category->name }}</a>@endif
      @endif
      @if($detail->visited)<span><i class="fa-regular fa-eye mr-1.5 text-selasih-500" aria-hidden="true"></i>{{ number_format($detail->visited, 0, ',', '.') }} kali dibaca</span>@endif
    </div>

    @if(!empty($detail->media) && !$pbIsPage)
      <figure class="mt-6 overflow-hidden rounded-3xl bg-pandan shadow-lembut">
        <img src="{{ $detail->thumbnail }}" alt="{{ $detail->title }}" class="h-auto w-full">
        @if(!empty($detail->media_description))
          <figcaption class="px-4 py-2.5 text-sm text-redup">{{ $detail->media_description }}</figcaption>
        @endif
      </figure>
    @endif

    <div class="konten mt-7">
      {!! $detail->content !!}
    </div>

    @if(count($pbTags))
      <div class="mt-8 flex flex-wrap items-center gap-2">
        <span class="text-sm font-semibold text-selasih-900">Tag:</span>
        @foreach($pbTags as $tag)
          <a href="{{ url($tag->url) }}" class="rounded-full border border-pandan bg-white px-3 py-1 text-sm text-selasih-800 hover:border-selasih-300 hover:bg-selasih-50">#{{ $tag->name }}</a>
        @endforeach
      </div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl border border-pandan bg-white px-5 py-4">
      <span class="text-sm font-semibold text-selasih-900"><i class="fa-solid fa-share-nodes mr-1.5 text-diraja-500" aria-hidden="true"></i>Bagikan:</span>
      <div class="share-button flex flex-wrap items-center gap-2">{{ share_button() }}</div>
    </div>

    @if($pbRelated->count())
      <section class="mt-12" aria-labelledby="pb-related-title">
        <h2 id="pb-related-title" class="mb-5 flex items-center gap-2 font-display text-2xl font-semibold text-selasih-900">
          @include(get_view('partials.ornamen'), ['class' => 'h-6 w-6 text-diraja-500']) {{ $pbModule->title ?? 'Tulisan' }} lainnya
        </h2>
        <div class="grid gap-5 sm:grid-cols-3">
          @foreach($pbRelated as $row)
            @include(get_view('partials.post-card'), ['row' => $row, 'variant' => 'grid'])
          @endforeach
        </div>
      </section>
    @endif
  </article>

  <div class="lg:col-span-4">
    @include(get_view('sidebar'), ['exclude' => $detail->id])
  </div>
</div>
