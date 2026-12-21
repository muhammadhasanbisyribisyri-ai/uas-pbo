<?php
/**
 * Konfigurasi aplikasi Kopsyah Talun Institut Attanwir.
 * Sesuaikan kredensial database dengan Laragon Anda.
 */
return [
    'app' => [
        'name'     => 'Kopsyah Talun Institut Attanwir',
        'timezone' => 'Asia/Jakarta',
        'debug'    => true,            // set false saat produksi
    ],
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'attanwir_db',
        'user'    => 'root',
        'pass'    => '',               // default Laragon: kosong
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name'     => 'ATTANWIR_SESSID',
        'lifetime' => 1800,            // idle timeout 30 menit
    ],
    // ---- Kebijakan pembiayaan: SESUAIKAN dengan ketentuan resmi Kopsyah Talun Institut Attanwir ----
    'pembiayaan' => [
        'akad'      => ['Murabahah'],   // tambahkan akad lain yang memang dipakai koperasi
        'tenor_min' => 1,               // bulan
        'tenor_max' => 60,              // bulan
    ],
    'security' => [
        'max_login_attempts' => 5,
        'lockout_seconds'    => 300,
    ],
];
