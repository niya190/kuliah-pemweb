<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Auth;
use App\Controllers\Dashboard;
use App\Controllers\Admin\Mahasiswa;
use App\Controllers\Mahasiswa\RencanaStudi;
use App\Controllers\Dosen\Nilai;

/**
 * @var RouteCollection $routes
 */

// Hapus semua route yang ada, ganti dengan:

// Auth Routes
$routes->get('/', [Auth::class, 'login']);
$routes->get('login', [Auth::class, 'login']);
$routes->post('login/attempt', [Auth::class, 'attemptLogin']);
$routes->get('logout', [Auth::class, 'logout']);

// Dashboard (opsional, bisa dihapus jika tidak digunakan)
$routes->get('dashboard', [Dashboard::class, 'index']);

// Admin Routes
$routes->group('admin', function($routes) {
    $routes->get('mahasiswa', [Mahasiswa::class, 'index']);
    $routes->get('mahasiswa/create', [Mahasiswa::class, 'create']);
    $routes->post('mahasiswa/create', [Mahasiswa::class, 'create']);
});

// Mahasiswa Routes  
$routes->group('mahasiswa', function($routes) {
    $routes->get('rencana-studi', [RencanaStudi::class, 'index']);
    $routes->get('rencana-studi/create', [RencanaStudi::class, 'create']);
    $routes->post('rencana-studi/create', [RencanaStudi::class, 'create']);
});

// Dosen Routes
$routes->group('dosen', function($routes) {
    $routes->get('jadwal', [Nilai::class, 'index']);
    $routes->get('mahasiswa/(:num)', [Nilai::class, 'mahasiswa/$1']);
    $routes->post('update-nilai', [Nilai::class, 'updateNilai']);
});

// Test Route untuk debugging
$routes->get('test-session', function() {
    echo "<pre>";
    echo "Session Data:\n";
    print_r(session()->get());
    echo "\nLogged in: " . (session()->get('logged_in') ? 'YES' : 'NO');
    echo "</pre>";
});

$routes->get('test-db', function() {
    $db = \Config\Database::connect();
    try {
        $db->query('SELECT 1');
        echo "Database connection: OK";
    } catch (\Exception $e) {
        echo "Database connection: FAILED - " . $e->getMessage();
    }
});
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('', 'Admin\Dashboard::index');
    // Mahasiswa (you already have)
    $routes->get('mahasiswa','Admin\Mahasiswa::index');
    $routes->get('mahasiswa/create','Admin\Mahasiswa::create');
    $routes->post('mahasiswa/store','Admin\Mahasiswa::store');
    $routes->get('mahasiswa/edit/(:segment)','Admin\Mahasiswa::edit/$1');
    $routes->post('mahasiswa/update/(:segment)','Admin\Mahasiswa::update/$1');
    $routes->post('mahasiswa/delete/(:segment)','Admin\Mahasiswa::delete/$1');

    // Dosen, MataKuliah, Ruangan, Jadwal (resource-like)
    $routes->get('dosen','Admin\Dosen::index');
    $routes->get('dosen/create','Admin\Dosen::create');
    $routes->post('dosen/store','Admin\Dosen::store');
    $routes->get('dosen/edit/(:segment)','Admin\Dosen::edit/$1');
    $routes->post('dosen/update/(:segment)','Admin\Dosen::update/$1');
    $routes->post('dosen/delete/(:segment)','Admin\Dosen::delete/$1');

    $routes->get('matakuliah','Admin\MataKuliah::index');
    $routes->get('matakuliah/create','Admin\MataKuliah::create');
    $routes->post('matakuliah/store','Admin\MataKuliah::store');
    $routes->get('matakuliah/edit/(:segment)','Admin\MataKuliah::edit/$1');
    $routes->post('matakuliah/update/(:segment)','Admin\MataKuliah::update/$1');
    $routes->post('matakuliah/delete/(:segment)','Admin\MataKuliah::delete/$1');

    $routes->get('ruangan','Admin\Ruangan::index');
    $routes->get('ruangan/create','Admin\Ruangan::create');
    $routes->post('ruangan/store','Admin\Ruangan::store');
    $routes->get('ruangan/edit/(:segment)','Admin\Ruangan::edit/$1');
    $routes->post('ruangan/update/(:segment)','Admin\Ruangan::update/$1');
    $routes->post('ruangan/delete/(:segment)','Admin\Ruangan::delete/$1');

    $routes->get('jadwal','Admin\Jadwal::index');
    $routes->get('jadwal/create','Admin\Jadwal::create');
    $routes->post('jadwal/store','Admin\Jadwal::store');
    $routes->get('jadwal/edit/(:segment)','Admin\Jadwal::edit/$1');
    $routes->post('jadwal/update/(:segment)','Admin\Jadwal::update/$1');
    $routes->post('jadwal/delete/(:segment)','Admin\Jadwal::delete/$1');
});

// Dosen (role:dosen)
$routes->group('dosen', ['filter' => 'role:dosen'], function($routes){
    $routes->get('', 'Dosen\Nilai::index'); // dosen base
    $routes->get('jadwal', 'Dosen\Nilai::index');
    $routes->get('nilai/(:segment)', 'Dosen\Nilai::daftarMahasiswa/$1'); // view mahasiswa per jadwal id
    $routes->post('nilai/simpan', 'Dosen\Nilai::simpanNilai');
});

// Mahasiswa (role:mahasiswa)
$routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], function($routes){
    $routes->get('', 'Mahasiswa\RencanaStudi::index');
    $routes->get('rencana', 'Mahasiswa\RencanaStudi::index'); 
    $routes->post('rencana/ambil', 'Mahasiswa\RencanaStudi::ambil');
    $routes->post('rencana/hapus/(:segment)', 'Mahasiswa\RencanaStudi::hapus/$1');
    $routes->get('rencana/hasil', 'Mahasiswa\RencanaStudi::hasilStudi');
});