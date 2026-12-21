<?php
/** @var Router $router */

// Publik
$router->get('login',  [AuthController::class, 'showLogin'], ['public' => true]);
$router->post('login', [AuthController::class, 'login'],     ['public' => true]);

// Terproteksi (harus login)
$router->get('',          [DashboardController::class, 'redirectHome']);
$router->get('dashboard', [DashboardController::class, 'index']);
$router->post('logout',   [AuthController::class, 'logout']);

// Tahap 7: Data Anggota (hapus hanya admin)
$router->get('anggota',                [AnggotaController::class, 'index']);
$router->get('anggota/create',         [AnggotaController::class, 'create']);
$router->post('anggota/store',         [AnggotaController::class, 'store']);
$router->get('anggota/{id}/edit',      [AnggotaController::class, 'edit']);
$router->post('anggota/{id}/update',   [AnggotaController::class, 'update']);
$router->post('anggota/{id}/delete',   [AnggotaController::class, 'destroy'], ['roles' => ['admin']]);

// Tahap 8: Simpanan (transaksi tidak dapat diubah/dihapus demi integritas catatan keuangan)
$router->get('simpanan',                [SimpananController::class, 'index']);
$router->get('simpanan/create',         [SimpananController::class, 'create']);
$router->post('simpanan/store',         [SimpananController::class, 'store']);
$router->get('simpanan/anggota/{id}',   [SimpananController::class, 'riwayat']);

// Tahap 9: Pembiayaan (persetujuan/penolakan hanya admin)
$router->get('pembiayaan',                 [PembiayaanController::class, 'index']);
$router->get('pembiayaan/create',          [PembiayaanController::class, 'create']);
$router->post('pembiayaan/store',          [PembiayaanController::class, 'store']);
$router->get('pembiayaan/{id}',            [PembiayaanController::class, 'show']);
$router->post('pembiayaan/{id}/approve',   [PembiayaanController::class, 'approve'], ['roles' => ['admin']]);
$router->post('pembiayaan/{id}/reject',    [PembiayaanController::class, 'reject'],  ['roles' => ['admin']]);

// Tahap 10: Pembayaran Angsuran (bukti dapat dicetak)
$router->get('angsuran',          [AngsuranController::class, 'index']);
$router->get('angsuran/create',   [AngsuranController::class, 'create']);
$router->post('angsuran/store',   [AngsuranController::class, 'store']);
$router->get('angsuran/{id}',     [AngsuranController::class, 'bukti']);

// Tahap 11: Laporan (siap cetak: tambahkan ?cetak=1)
$router->get('laporan',          [LaporanController::class, 'index']);
$router->get('laporan/{jenis}',  [LaporanController::class, 'show']);

// Tahap 12: Manajemen Pengguna (SEMUA rute hanya untuk admin, dicek di backend)
$admin = ['roles' => ['admin']];
$router->get('users',                [UserController::class, 'index'],   $admin);
$router->get('users/create',         [UserController::class, 'create'],  $admin);
$router->post('users/store',         [UserController::class, 'store'],   $admin);
$router->get('users/{id}/edit',      [UserController::class, 'edit'],    $admin);
$router->post('users/{id}/update',   [UserController::class, 'update'],  $admin);
$router->post('users/{id}/delete',   [UserController::class, 'destroy'], $admin);
