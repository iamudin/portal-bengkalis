<?php
add_option('template', [
    ['Header Beranda', 'break'],
    ['Mode Header', ['type' => 'toggle', 'on' => 'Video', 'off' => 'Gambar'], 'false'],
    ['Video Header', 'file', 'video/mp4'],
    ['URL Video Header', 'url'],
    ['Putar Video di Ponsel', ['type' => 'toggle', 'on' => 'Ya', 'off' => 'Tidak'], 'false'],
    ['Hero BG', 'file', 'image/png,image/jpeg,image/webp'],
    ['Judul Header', 'text', 'Pemerintah Kabupaten Bengkalis'],
    ['Tagline Header', 'textarea', 'Informasi, layanan, dan berita resmi Pemerintah Kabupaten Bengkalis dalam satu pintu.'],
    ['Banner & Footer', 'break'],
    ['Banner Home', 'file', 'image/png,image/jpeg,image/webp'],
    ['Logo Footer', 'file', 'image/png,image/jpeg,image/webp'],
    ['Footer BG', 'file', 'image/png,image/jpeg,image/webp'],
    ['Peta Lokasi', 'url'],
]);

use_module([
    'kelurahan-desa' => [
        'active' => true,
        'datatable' => ['custom_column' => ['Alamat Kantor', 'Website', 'Email', 'Link Survei']],
        'form' => [
            // Ditambahkan ke field bawaan (Alamat Kantor, Email, Telp, Website).
            'custom_field' => [
                ['Link Survei', ['type' => 'text']],
                ['Koordinat Kantor', ['type' => 'coordinate', 'center' => '1.4667, 102.1095', 'zoom' => 11, 'address_field' => 'Alamat Kantor', 'helper' => 'Titik kantor kelurahan/desa untuk peta. Cari nama tempat, klik peta, geser penanda, atau tempel tautan Google Maps.']],
            ],
        ],
    ],
    'pengumuman' => true,
    'layanan' => [
        'web' => ['sortable' => true],
        'datatable' => ['custom_column' => ['Alamat Kantor', 'Website', 'Email']],
        'form' => [
            'category' => true,
            'tag' => true,
            'post_parent' => ['Unit Pengelola', 'unit-kerja'],
            'custom_field' => [
                ['Basis Aplikasi', ['type' => 'select', 'options' => ['Mobile', 'Web', 'Desktop']]],
                ['Versi', ['type' => 'text']],
                ['Url', ['type' => 'text']],
                ['Vendor', ['type' => 'text']],
                ['Kontak', ['type' => 'text']],

            ]
        ]
    ],
    'sakip' => ['web' => ['auto_query' => false], 'datatable' => ['custom_column' => ['File']]],
    'directory' => [
        'active' => true,
        'datatable' => ['custom_column' => ['Alamat', 'Koordinat']],
        'form' => [
            'tag' => true,
            // Ditambahkan ke field bawaan (Alamat, Telp, Instagram, Facebook, Youtube, Website) untuk peta & info direktori.
            'custom_field' => [
                ['Koordinat', ['type' => 'coordinate', 'center' => '1.4667, 102.1095', 'zoom' => 10, 'address_field' => 'Alamat', 'helper' => 'Titik lokasi untuk peta direktori. Cari nama tempat, klik peta, geser penanda, atau tempel tautan Google Maps.']],
                ['Jam Operasional', ['type' => 'text', 'helper' => 'Contoh: Senin-Jumat 07.30-16.00 WIB, atau Buka 24 jam.']],
                ['Tarif', ['type' => 'text', 'helper' => 'Contoh: Gratis, atau Rp5.000 per orang.']],
                ['Email', ['type' => 'email']],
                ['Fasilitas', ['type' => 'textarea', 'helper' => 'Pisahkan dengan koma. Contoh: Parkir, Toilet, Musala, Akses kursi roda.']],
            ],
        ],
    ],
    'kepegawaian' => ['active' => false],
    'unit-kerja' => ['form' => ['custom_field' => [['Link Survei', ['type' => 'text']]]], 'web' => ['auto_query' => false], 'datatable' => ['custom_column' => ['Link Survei'], 'child_count' => ['Kelurahan-desa', 'Layanan']]],
    'berita' => ['form' => ['post_parent' => ['Unit Terkait', 'unit-kerja']]],
    'link-terkait' => ['active' => true, 'form' => ['category' => true], 'web' => ['sortable' => true]],
    'download' => ['web' => ['auto_query' => true], 'form' => ['post_parent' => ['Unit Terkait', 'unit-kerja'], 'thumbnail' => true, 'looping_data' => [['File', 'file'], ['Nama File', 'text']]]],
    'countdown' => [
        'datatable' => ['custom_column' => 'Waktu'],
        'form' => [
            'custom_field' => [
                ['Waktu', 'datetime', 'required']
            ]
        ]
    ]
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
            'custom_column' => ['Link Youtube', 'IP', 'Pesan Maintenance'],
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
                ['IP', ['type' => 'text']],
                ['Link Youtube', ['type' => 'text']],
                ['Pesan Maintenance', ['type' => 'text']]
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
add_route('public', [
    'path' => 'https://cctv.bengkaliskab.go.id',
    'method' => ['get', 'post'],
    'name' => 'cctv',
    'seo' => false,
    'function' => 'index',
    'controller' => App\Http\Controllers\CctvController::class
]);

/* ------------------------------------------------------------------ */
/* Bantuan direktori (dipakai directory/index, category, detail)       */
/* ------------------------------------------------------------------ */

if (!function_exists('pb_dir_style')) {
    /** Warna & ikon penanda peta per kategori direktori, ditebak dari slug/nama kategori. */
    function pb_dir_style($category, int $index = 0): array
    {
        $key = strtolower(trim(($category->slug ?? '') . ' ' . ($category->name ?? (is_string($category) ? $category : ''))));
        $map = [
            ['wisata|pariwisata|pantai|taman|rekreasi', '#d9480f', 'fa-umbrella-beach'],
            ['pendidikan|sekolah|kampus|madrasah|universitas', '#2563eb', 'fa-graduation-cap'],
            ['kesehatan|rumah-sakit|rumah sakit|puskesmas|klinik', '#dc2626', 'fa-hospital'],
            ['ibadah|masjid|gereja|vihara|pura|klenteng', '#059669', 'fa-mosque'],
            ['transportasi|pelabuhan|terminal|bandara', '#0891b2', 'fa-ship'],
            ['pemerintahan|kantor', '#3c6e57', 'fa-building-columns'],
            ['kuliner|makan|restoran', '#ca8a04', 'fa-utensils'],
            ['olahraga|stadion|lapangan', '#db2777', 'fa-futbol'],
            ['hotel|penginapan|homestay', '#9333ea', 'fa-bed'],
            ['fasilitas|umum|publik', '#7c3aed', 'fa-landmark'],
        ];
        foreach ($map as [$pattern, $color, $icon]) {
            if ($key !== '' && preg_match('/' . $pattern . '/', $key)) {
                return ['color' => $color, 'icon' => $icon];
            }
        }
        $fallback = ['#0f766e', '#b45309', '#4f46e5', '#be123c', '#15803d', '#475569'];
        return ['color' => $fallback[$index % count($fallback)], 'icon' => 'fa-location-dot'];
    }
}

if (!function_exists('pb_dir_coord')) {
    /** "1.4726, 102.1133" (atau dipisah spasi/titik koma) menjadi [lat, lng]; null bila tidak valid. */
    function pb_dir_coord($value): ?array
    {
        if (!preg_match('/(-?\d{1,2}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)/', (string) $value, $m)) {
            return null;
        }
        $lat = (float) $m[1];
        $lng = (float) $m[2];
        return (abs($lat) <= 90 && abs($lng) <= 180 && ($lat != 0.0 || $lng != 0.0)) ? [$lat, $lng] : null;
    }
}

if (!function_exists('pb_dir_km')) {
    /** Jarak garis lurus (haversine) dalam km. */
    function pb_dir_km(array $a, array $b): float
    {
        $r = 6371.0;
        $dLat = deg2rad($b[0] - $a[0]);
        $dLng = deg2rad($b[1] - $a[1]);
        $h = sin($dLat / 2) ** 2 + cos(deg2rad($a[0])) * cos(deg2rad($b[0])) * sin($dLng / 2) ** 2;
        return 2 * $r * asin(min(1, sqrt($h)));
    }
}

if (!function_exists('pb_dir_jarak')) {
    function pb_dir_jarak(float $km): string
    {
        if ($km < 1) {
            return max(10, (int) round($km * 1000 / 10) * 10) . ' m';
        }
        return ($km < 10 ? number_format($km, 1, ',', '.') : number_format($km, 0, ',', '.')) . ' km';
    }
}

if (!function_exists('pb_dir_link')) {
    /** Nilai field sosial media/website menjadi URL lengkap. $base untuk nama pengguna, mis. https://instagram.com/ */
    function pb_dir_link($value, string $base = ''): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (preg_match('~^https?://~i', $value)) {
            return $value;
        }
        if ($base !== '' && !str_contains($value, '.')) {
            return $base . ltrim($value, '@');
        }
        return 'https://' . ltrim($value, '/');
    }
}

if (!function_exists('pb_dir_lokasi')) {
    /** "Desa, Kecamatan" dari post_parent (kelurahan-desa) dan induknya (kecamatan). */
    function pb_dir_lokasi($desa): ?string
    {
        if (!$desa) {
            return null;
        }
        $kec = $desa->parent->title ?? null;
        return trim($desa->title . ($kec ? ', ' . $kec : ''));
    }
}

/* ------------------------------------------------------------------ */
/* Bantuan kelurahan/desa (dipakai kelurahan-desa/index & detail)      */
/* ------------------------------------------------------------------ */

if (!function_exists('pb_desa_web')) {
    /** Field website kelurahan/desa menjadi URL lengkap; null bila kosong, "-", atau bukan nama domain. */
    function pb_desa_web($value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || !str_contains($value, '.')) {
            return null;
        }
        $url = preg_match('~^https?://~i', $value) ? $value : 'https://' . ltrim($value, '/');
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}

if (!function_exists('pb_desa_domain')) {
    /** https://www.pedekik.desa.id/ menjadi pedekik.desa.id untuk label tautan. */
    function pb_desa_domain(?string $url): ?string
    {
        return $url ? preg_replace('~^https?://(www\.)?~i', '', rtrim($url, '/')) : null;
    }
}

if (!function_exists('pb_desa_isi')) {
    /** Nilai field teks; "-" dan isian kosong dianggap belum diisi. */
    function pb_desa_isi($value): ?string
    {
        $value = trim((string) $value);
        return ($value === '' || trim($value, '-. ') === '') ? null : $value;
    }
}
