<?php
add_option('template',[
	['Header Beranda','break'],
	['Mode Header',['type'=>'toggle','on'=>'Video','off'=>'Gambar'],'false'],
	['Video Header','file','video/mp4'],
	['URL Video Header','url'],
	['Putar Video di Ponsel',['type'=>'toggle','on'=>'Ya','off'=>'Tidak'],'false'],
	['Hero BG','file','image/png,image/jpeg,image/webp'],
	['Judul Header','text','Pemerintah Kabupaten Bengkalis'],
	['Tagline Header','textarea','Informasi, layanan, dan berita resmi Pemerintah Kabupaten Bengkalis dalam satu pintu.'],
	['Banner & Footer','break'],
	['Banner Home','file','image/png,image/jpeg,image/webp'],
	['Logo Footer','file','image/png,image/jpeg,image/webp'],
	['Footer BG','file','image/png,image/jpeg,image/webp'],
	['Peta Lokasi','url'],
]);

use_module([
'kelurahan-desa'=>['form'=>['custom_field'=>[['Link Survei',['type'=>'text']]]],'active'=>true,'datatable'=>['custom_column'=>['Alamat Kantor','Website','Email','Link Survei']]],
'pengumuman'=>true,
'layanan'=>[
	'web'=>['sortable'=>true],
	'datatable'=>['custom_column'=>['Alamat Kantor','Website','Email']],
	'form'=>[
		'category'=>true,
		'tag'=>true,
		'post_parent'=>['Unit Pengelola','unit-kerja'],
		'custom_field'=>[
						 ['Basis Aplikasi',['type'=>['Mobile','Web','Desktop']]],
						 ['Versi',['type'=>'text']],
						 ['Url',['type'=>'text']],
						 ['Vendor',['type'=>'text']],
						 ['Kontak',['type'=>'text']],
						
					]
]
],
'sakip'=>['web'=>['auto_query'=>false],'datatable'=>['custom_column'=>['File']]],
'directory'=>['active'=>true,'form'=>['tag'=>true]],
'kepegawaian'=>['active'=>false],
'unit-kerja'=>['form'=>['custom_field'=>[['Link Survei',['type'=>'text']]]],'web'=>['auto_query'=>false],'datatable'=>['custom_column'=>['Link Survei'],'child_count'=>['Kelurahan-desa','Layanan']]],
'berita'=>['form'=>['post_parent'=>['Unit Terkait','unit-kerja']]],
'link-terkait' => ['active'=>true,'form'=>['category'=>true],'web'=>['sortable'=>true]],
'download' => ['web'=>['auto_query'=>true],'form'=>['post_parent' => ['Unit Terkait','unit-kerja'],'thumbnail'=>true,'looping_data'=>[['File','file'],['Nama File','text']]]],
'countdown'=>['datatable'=>['custom_column'=>'Waktu'],'form'=>['custom_field'=>[
['Waktu','datetime','required']
]]]
]);

add_module(
[
	      'position' => 4,
            'name' => 'cctv-center',
            'title' => 'CCTv',
            'description' => 'Menu Untuk Mengelola CCTV',
            'parent' => false,
            'icon' => 'fa-camera',
            'route' => ['index', 'create', 'show', 'update', 'delete'],
            'datatable' => [
                'custom_column' => ['Link Youtube','IP','Pesan Maintenance'],
                'data_title' => 'Nama Titik',
            ],
            'form' => [
                'unique_title' => true,
                'post_parent' => false,
                'thumbnail' => false,
                'editor' => false,
                'category' => false,
                'tag' => false,
                'looping_name' => 'Arsip',
                'looping_data' => false,
                'custom_field' => [
                    ['IP', ['type'=>'text']],
                    ['Link Youtube', ['type'=>'text']],
					['Pesan Maintenance',['type'=>'text']]
                ],
            ],
            'web' => [
                'api' => false,
                'archive' => true,
                'index' => false,
                'detail' => false,
                'history' => false,
                'auto_query' => false,
                'sortable' => true,
            ],
            'public' => false,
            'cache' => false,
            'active' => true,
        
]
);
add_module(
[
	      'position' => 4,
            'name' => 'tautan',
            'title' => 'Tautan',
            'description' => 'Menu Untuk Mengelola Tautan',
            'parent' => false,
            'icon' => 'fa-link',
            'route' => ['index', 'create', 'show', 'update', 'delete'],
            'datatable' => [
                'custom_column' => false,
                'data_title' => 'Nama Tautan',
            ],
            'form' => [
                'unique_title' => true,
                'post_parent' => false,
                'thumbnail' => false,
                'editor' => false,
                'category' => false,
                'tag' => false,
                'looping_name' => 'Arsip',
                'looping_data' => false,
                'custom_field' => false,
            ],
            'web' => [
                'api' => false,
                'archive' => false,
                'index' => false,
                'detail' => true,
                'history' => false,
                'auto_query' => false,
                'sortable' => false,
            ],
            'public' => true,
            'cache' => false,
            'active' => true,
        
]
);
add_module(
[
	      'position' => 4,
            'name' => 'event',
            'title' => 'Event',
            'description' => 'Menu Untuk Mengelola Event',
            'parent' => false,
            'icon' => 'fa-calendar-check-o',
            'route' => ['index', 'create', 'show', 'update', 'delete'],
            'datatable' => [
                'custom_column' => 'Tanggal',
                'data_title' => 'Nama Pegawai',
            ],
            'form' => [
                'unique_title' => true,
                'post_parent' => ['Pelaksana', 'unit-kerja'],
                'thumbnail' => true,
                'editor' => true,
                'category' => false,
                'tag' => false,
                'looping_name' => 'Arsip',
                'looping_data' => false,
                'custom_field' => [
                    ['Tanggal', 'date'],
                    ['Alamat', 'text'],
                    ['Tempat', 'text']
                ],
            ],
            'web' => [
                'api' => false,
                'archive' => true,
                'index' => true,
                'detail' => false,
                'history' => false,
                'auto_query' => true,
                'sortable' => false,
            ],
            'public' => true,
            'cache' => false,
            'active' => true,
        
]
);
add_controller(['CctvController.php']);
add_route('public',[
        'path' => 'https://cctv.bengkaliskab.go.id',
        'method' => ['get','post'],
        'name' => 'cctv',
		'seo'=>false,
        'function' => 'index',
        'controller' => App\Http\Controllers\CctvController::class
]);