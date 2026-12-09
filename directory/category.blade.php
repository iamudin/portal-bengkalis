{{-- Direktori per kategori: peta yang sama, lapisan kategori ini langsung terpilih. Data: $index, $category. --}}
@php $pbModule = get_module('directory'); @endphp

@include(get_view('partials.page-head'), [
  'title' => $category->name,
  'subtitle' => 'Lokasi ' . e($category->name) . ' di Kabupaten Bengkalis beserta titik koordinatnya di peta.',
  'icon' => pb_dir_style($category)['icon'],
  'crumbs' => [[$pbModule->title ?? 'Direktori', url('directory')], [$category->name, null]],
])

@include(get_view('partials.direktori-peta'), ['pbActiveCat' => $category->slug])
