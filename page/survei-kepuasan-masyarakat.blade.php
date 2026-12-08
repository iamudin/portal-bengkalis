{{ web_header() }}

@php
$kategori = collect(query()->index_sort_by_category('unit-kerja'))
    ->where('slug','!=','bagian');
@endphp

<section class="max-w-7xl mx-auto p-6"
         x-data="{
            tab: 'all',
            keyword: ''
         }">

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-green-800">
            <i class="fa fa-smile"></i> Link Survei Kepuasan Masyarakat
        </h1>
        <p class="text-gray-600 mt-2">
            Silahkan pilih perangkat daerah yang ingin Anda nilai melalui Survei Kepuasan Masyarakat (SKM).
        </p>
    </div>

    <!-- Pencarian -->
    <div class="max-w-xl mx-auto mb-6">
        <div class="relative">
            <input
                type="text"
                x-model="keyword"
                placeholder="Cari nama perangkat daerah..."
                class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-3 focus:ring-2 focus:ring-green-600 focus:border-green-600">

            <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="flex flex-wrap justify-center gap-2 mb-8">

        <button
            @click="tab='all'"
            :class="tab=='all'
                ? 'bg-green-700 text-white'
                : 'bg-white text-gray-700 border'"
            class="px-4 py-2 rounded-lg font-medium transition">
            Semua
        </button>

        @foreach($kategori as $kat)
            <button
                @click="tab='{{ $kat->slug }}'"
                :class="tab=='{{ $kat->slug }}'
                    ? 'bg-green-700 text-white'
                    : 'bg-white text-gray-700 border'"
                class="px-4 py-2 rounded-lg font-medium transition">
                {{ $kat->name }}
            </button>
        @endforeach
		   <button
                @click="tab='kelurahan'"
                :class="tab=='kelurahan'
                    ? 'bg-green-700 text-white'
                    : 'bg-white text-gray-700 border'"
                class="px-4 py-2 rounded-lg font-medium transition">
               Kelurahan
            </button>

    </div>

    <!-- Informasi -->
    <div class="bg-green-50 border border-green-100 rounded-lg p-3 text-center text-sm text-green-700 mb-8">
        Gunakan filter kategori atau kolom pencarian untuk menemukan perangkat daerah dengan cepat.
    </div>

    <!-- Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

        @foreach($kategori as $row)
            @foreach($row->posts as $unit)

                @php
                    $linkSurvei = $unit->field?->link_survei ?? '';
                @endphp
 @if($linkSurvei || $unit->title=='Sekretariat Daerah')
		@if( $unit->title=='Sekretariat Daerah')
		@foreach(query()->index_child('unit-kerja',$unit->id) as $unit)
		 @php
                    $linkSurvei = $unit->field?->link_survei ?? '';
                @endphp
	 @if($linkSurvei )
	 <!-- Item -->
    <article    x-show="
                        (tab=='all' || tab=='{{ $row->slug }}') &&
                        '{{ strtolower(addslashes($unit->title)) }}'.includes(keyword.toLowerCase())
                    "
                    x-transition class="bg-white border rounded-2xl shadow-sm hover:shadow-lg transition p-4">
        <div class="flex gap-4">
            <!-- Thumbnail kiri -->
            <div class="shrink-0">
                <img
                    src="{{$unit->thumbnail}}"
                    class="w-24 h-24 rounded-xl object-cover border">
            </div>
            <!-- Konten tengah -->
            <div class="flex-1">

                <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                    {{$row->name}}
                </span>

                <h3 class="mt-2 font-bold text-green-800 leading-tight">
                    {{$unit->title}}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Scan QR Code atau klik tombol survei.
                </p>

                <div class="mt-3">
                    <a href="{{$linkSurvei}}"
                       class="inline-flex items-center px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800">
                        <i class="fa fa-external-link-alt mr-2"></i>
                        Isi Survei
                    </a>
                </div>

            </div>

            <!-- QR kanan -->
            <div class="shrink-0">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{$linkSurvei}}"
                    class="w-24 h-24 rounded-lg border bg-white p-1">
            </div>

        </div>

    </article>

		@endif
		@endforeach
		@else
           <article    x-show="
                        (tab=='all' || tab=='{{ $row->slug }}') &&
                        '{{ strtolower(addslashes($unit->title)) }}'.includes(keyword.toLowerCase())
                    "
                    x-transition class="bg-white border rounded-2xl shadow-sm hover:shadow-lg transition p-4">
        <div class="flex gap-4">
            <!-- Thumbnail kiri -->
            <div class="shrink-0">
                <img
                    src="{{$unit->thumbnail}}"
                    class="w-24 h-24 rounded-xl object-cover border">
            </div>
            <!-- Konten tengah -->
            <div class="flex-1">

                <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                    {{$row->name}}
                </span>

                <h3 class="mt-2 font-bold text-green-800 leading-tight">
                    {{$unit->title}}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Scan QR Code atau klik tombol survei.
                </p>

                <div class="mt-3">
                    <a href="{{$linkSurvei}}"
                       class="inline-flex items-center px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800">
                        <i class="fa fa-external-link-alt mr-2"></i>
                        Isi Survei
                    </a>
                </div>

            </div>

            <!-- QR kanan -->
            <div class="shrink-0">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{$linkSurvei}}"
                    class="w-24 h-24 rounded-lg border bg-white p-1">
            </div>

        </div>

    </article>
@endif
		@endif

            @endforeach
        @endforeach

  @foreach(query()->index_by_category('kelurahan-desa','kelurahan',false) as $unit)

                @php
                    $linkSurvei = $unit->field?->link_survei ?? '';
                @endphp
              <article    x-show="
                        (tab=='all' || tab=='kelurahan') &&
                        '{{ strtolower(addslashes($unit->title)) }}'.includes(keyword.toLowerCase())
                    "
                    x-transition class="bg-white border rounded-2xl shadow-sm hover:shadow-lg transition p-4">
        <div class="flex gap-4">
            <!-- Thumbnail kiri -->
            <div class="shrink-0">
                <img
                    src="{{$unit->thumbnail}}"
                    class="w-24 h-24 rounded-xl object-cover border">
            </div>
            <!-- Konten tengah -->
            <div class="flex-1">

                <span class="inline-flex px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                    Kelurahan
                </span>

                <h3 class="mt-2 font-bold text-green-800 leading-tight">
                   {{$unit->title}}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Scan QR Code atau klik tombol survei.
                </p>

                <div class="mt-3">
                    <a href="{{$linkSurvei}}"
                       class="inline-flex items-center px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800">
                        <i class="fa fa-external-link-alt mr-2"></i>
                        Isi Survei
                    </a>
                </div>

            </div>

            <!-- QR kanan -->
            <div class="shrink-0">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{$linkSurvei}}"
                    class="w-24 h-24 rounded-lg border bg-white p-1">
            </div>

        </div>

    </article>

            @endforeach
    </div>

</section>

@unless(\Leazycms\Web\Support\SpaNavigate::frontendEnabled())
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endunless

{{ web_footer() }}