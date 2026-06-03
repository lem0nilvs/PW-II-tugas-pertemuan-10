<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\KategoriController;


// ======================================
// ROUTE DEFAULT
// ======================================

Route::get('/', function () {
    return view('welcome');
});


// ======================================
// ROUTE CONTROLLER
// ======================================

// Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);

Route::get('/buku/{id}', [PerpustakaanController::class, 'show']);

Route::get('/about', [PerpustakaanController::class, 'about']);


// ======================================
// ROUTE RETURN TEXT
// ======================================

Route::get('/hello', function () {
    return 'Hello dari Laravel!';
});


// ======================================
// ROUTE HTML
// ======================================

Route::get('/info', function () {
    return '<h1>Sistem Perpustakaan</h1><p>Selamat datang!</p>';
});


// ======================================
// ROUTE JSON
// ======================================

Route::get('/buku', function () {
    return [
        'judul' => 'Laravel Programming',
        'pengarang' => 'John Doe',
        'harga' => 150000
    ];
});


// ======================================
// ROUTE OPTIONAL PARAMETER
// ======================================

// Route::get('/kategori/{nama?}', function ($nama = 'Semua Kategori') {
//     return "Menampilkan kategori: " . $nama;
// });


// ======================================
// ROUTE MULTIPLE PARAMETER
// ======================================

Route::get('/search/{kategori}/{keyword}', function ($kategori, $keyword) {
    return "Cari buku kategori: $kategori dengan keyword: $keyword";
});


// ======================================
// NAMED ROUTE
// ======================================

// Route::get('/perpustakaan', function () {
//     return 'Halaman Perpustakaan';
// })->name('perpus.home');


// ======================================
// TEST ROUTE
// ======================================

Route::get('/test-route', function () {

    // $url = route('perpus.home');

    return "Test route berhasil";
});


// ======================================
// ROUTE PERPUSTAKAAN VIEW
// ======================================

Route::get('/perpustakaan', function () {

    $nama_sistem = "Sistem Perpustakaan Laravel";
    $versi = "12.x";
    $total_buku = 5;

    $buku_list = [

        [
            'judul' => 'Pemrograman PHP',
            'pengarang' => 'Budi Raharjo',
            'harga' => 75000,
            'stok' => 10
        ],

        [
            'judul' => 'Laravel Framework',
            'pengarang' => 'Andi Nugroho',
            'harga' => 125000,
            'stok' => 5
        ],

        [
            'judul' => 'MySQL Database',
            'pengarang' => 'Siti Aminah',
            'harga' => 95000,
            'stok' => 0
        ],

        [
            'judul' => 'Web Design',
            'pengarang' => 'Dedi Santoso',
            'harga' => 85000,
            'stok' => 8
        ],

        [
            'judul' => 'JavaScript Modern',
            'pengarang' => 'Rina Wijaya',
            'harga' => 80000,
            'stok' => 12
        ]
    ];

    return view('perpustakaan.index', [

        'nama_sistem' => $nama_sistem,
        'versi' => $versi,
        'total_buku' => $total_buku,
        'buku_list' => $buku_list

    ]);

})->name('perpustakaan.index');


// ======================================
// ROUTE ANGGOTA
// ======================================

Route::get('/anggota', function () {

    $anggota_list = [

        [
            'id' => 1,
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif'
        ],

        [
            'id' => 2,
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081234567891',
            'alamat' => 'Bandung',
            'status' => 'Aktif'
        ],

        [
            'id' => 3,
            'kode' => 'AGT-003',
            'nama' => 'Rudi Hermawan',
            'email' => 'rudi@email.com',
            'telepon' => '081234567892',
            'alamat' => 'Surabaya',
            'status' => 'Nonaktif'
        ],

        [
            'id' => 4,
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081234567893',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif'
        ],

        [
            'id' => 5,
            'kode' => 'AGT-005',
            'nama' => 'Andi Pratama',
            'email' => 'andi@email.com',
            'telepon' => '081234567894',
            'alamat' => 'Semarang',
            'status' => 'Aktif'
        ]

    ];

    return view('anggota.index', compact('anggota_list'));

})->name('anggota.index');



Route::get('/anggota/{id}', function ($id) {

    $anggota_list = [

        1 => [
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif'
        ],

        2 => [
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081234567891',
            'alamat' => 'Bandung',
            'status' => 'Aktif'
        ],

        3 => [
            'kode' => 'AGT-003',
            'nama' => 'Rudi Hermawan',
            'email' => 'rudi@email.com',
            'telepon' => '081234567892',
            'alamat' => 'Surabaya',
            'status' => 'Nonaktif'
        ],

        4 => [
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081234567893',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif'
        ],

        5 => [
            'kode' => 'AGT-005',
            'nama' => 'Andi Pratama',
            'email' => 'andi@email.com',
            'telepon' => '081234567894',
            'alamat' => 'Semarang',
            'status' => 'Aktif'
        ]

    ];

    $anggota = $anggota_list[$id] ?? null;

    return view('anggota.show', compact('anggota'));

})->name('anggota.show');


// ======================================
// ROUTE KATEGORI
// ======================================

Route::get('/kategori', [KategoriController::class, 'index'])
    ->name('kategori.index');

Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search'])
    ->name('kategori.search');

Route::get('/kategori/{id}', [KategoriController::class, 'show'])
    ->name('kategori.show');
