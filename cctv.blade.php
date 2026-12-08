<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CCTv Bengkalis</title>
	<meta property="og:site_name" content="CCTv Bengkalis">
	<meta name="robots" content="index,follow">
	<meta name="author" content="Abu Umar's House">
	<meta name="copyright" content="© 2025 - Build by LeazyCMS">
	<meta name="description" content="Pantau Antrian Penyeberangan Roro Air Putih dan Sei Selari">
	<meta name="keywords" content="CCTv,Roro">
<meta property="og:type" content="website">
<meta property="og:url"  content="https://cctv.bengkaliskab.go.id">
<meta property="og:title" content="CCTv Bengkalis">
<meta property="og:description" content="Pantau Antrian Penyeberangan Roro Air Putih dan Sei Selari">
<meta property="og:image" content="https://bengkaliskab.go.id{{get_option('icon')}}">
  <link rel="stylesheet" href="{{ template_asset('assets/css/style.css') }}?v={{ @filemtime(public_path('template/' . template() . '/assets/css/style.css')) ?: '1' }}">
  <style>
    /* Animasi lembut saat hover */
    .video-container:hover {
      transform: scale(1.03);
      transition: transform 0.3s ease-in-out;
    }
  </style>
	
</head>
		 @if(request('monitor'))
	<body class="text-gray-200">
	    <main class="grid grid-cols-3 grid-rows-3 h-screen w-screen">
    <!-- Setiap CCTV -->
	@foreach(query()->index_sort('cctv-center') as $row)
    <div class="video-container relative border border-gray-800">
      <iframe class="w-full h-full" src="{{$row->field?->link_youtube}}" allowfullscreen></iframe>
      <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-xs text-center py-1"><marquee>{!!str_replace('(br)','',$row->title)!!}</marquee></div>
    </div>
	@endforeach
	  </main>
	</body>
	@else
<body class="bg-gradient-to-b from-blue-50 to-gray-100 text-gray-800 min-h-screen flex flex-col">

  <!-- Header -->
  <header class="fixed top-0 left-0 w-full z-50 shadow-md" style="background: linear-gradient(90deg, rgba(1, 151, 61, 1) 0%, rgba(217, 9, 9, 1) 53%, rgba(249, 255, 0, 1) 100%);">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-3">
      <div class="flex items-center space-x-3">
        <img src="https://bengkaliskab.go.id/media/cctv.gif" alt="Logo" class="w-8 h-8">
        <h1 class="text-xl font-semibold tracking-wide text-white">CCTv Bengkalis</h1>
      </div>
    <nav class="hidden md:flex space-x-6 text-sm font-medium">
     <a href="/?monitor=true"
   class="inline-flex items-center gap-2 bg-white hover:text-white  hover:bg-blue-700 text-black font-medium px-4 py-2 rounded-lg transition duration-200">
  <!-- Icon monitor -->
  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
       viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M3 4.5h18v12H3v-12zM7.5 18h9m-4.5 0v1.5" />
  </svg>
  <span>Versi Monitor</span>
</a>
  
      </nav>
    </div>
  </header>

  <!-- Konten utama -->
	
  <main class="flex-1 mt-20 mb-10 px-6">

    <!-- Grid CCTV -->

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-7xl mx-auto">
      
 	@foreach(query()->index_sort('cctv-center') as $row)
      <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-lg video-container">
        <iframe class="w-full aspect-video" src="{{$row->field?->link_youtube}}" 
          title="CCTV 9" allowfullscreen></iframe>
        <div class="p-3 text-center text-sm font-medium text-gray-600 bg-gray-50">{!!str_replace('(br)','<br>',$row->title)!!} @if(isset($row->field->pesan_maintenance) && $row->field->pesan_maintenance !='') <br>  <h6 class="text-red-600 !text-red-600">{{$row->field->pesan_maintenance}}</h6>
 @endif</div>
      </div>
		@endforeach
	

    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center py-4 text-sm text-gray-500">
	  <center><img src="{{url('stats.webp')}}" style="height:250px" class="rounded-md"></center>  <br>
    © 2025 CCTV Bengkalis. All rights reserved.
  </footer>

</body>
	@endif
</html>