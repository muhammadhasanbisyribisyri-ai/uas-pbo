<?php
/** Fungsi bantu global untuk view. */

function e(mixed $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}
function asset(string $path): string {
    return url('assets/' . ltrim($path, '/'));
}
function rupiah(mixed $n): string {
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}
function tgl_id(?string $date): string {
    if (!$date) return '-';
    $bulan = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($date);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}
function abort(int $code, string $message = ''): never {
    http_response_code($code);
    $titles = [403 => 'Akses Ditolak', 404 => 'Halaman Tidak Ditemukan', 405 => 'Metode Tidak Diizinkan', 419 => 'Sesi Formulir Kedaluwarsa'];
    $title = $titles[$code] ?? 'Terjadi Kesalahan';
    require ROOT_PATH . '/resources/views/errors/error.php';
    exit;
}
