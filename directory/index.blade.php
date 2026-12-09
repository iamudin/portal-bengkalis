{{-- Direktori lokasi: peta sebaran GIS + daftar yang bisa disaring. Data: $index (tidak dipakai; seluruh lokasi dimuat untuk peta). --}}
@php $pbModule = get_module('directory'); @endphp

@include(get_view('partials.page-head'), [
  'title' => $pbModule->title ?? 'Direktori',
  'subtitle' => 'Peta sebaran objek wisata, sekolah, fasilitas kesehatan, tempat ibadah, dan fasilitas umum di Kabupaten Bengkalis.',
  'icon' => 'fa-map-location-dot',
  'crumbs' => [[$pbModule->title ?? 'Direktori', null]],
])

@include(get_view('partials.direktori-peta'))
