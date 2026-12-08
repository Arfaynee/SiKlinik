<?php
declare(strict_types=1);

// Buffer output so POST handlers in page modules can safely issue redirects.
// This prevents 'headers already sent' when a form is processed after the shared header.
ob_start();

require_once __DIR__ . '/includes/bootstrap.php';

$page = (string)($_GET['page'] ?? 'dashboard');
$routes = [
    'dashboard' => ['file' => 'dashboard.php', 'title' => 'Dashboard Klinik', 'roles' => ['petugas', 'kepala_klinik']],
    'pasien' => ['file' => 'pasien.php', 'title' => 'Data Pasien', 'roles' => ['petugas', 'kepala_klinik']],
    'pasien-form' => ['file' => 'pasien-form.php', 'title' => 'Form Pasien', 'roles' => ['petugas']],
    'pasien-detail' => ['file' => 'pasien-detail.php', 'title' => 'Detail Pasien', 'roles' => ['petugas', 'kepala_klinik']],
    'dokter' => ['file' => 'dokter.php', 'title' => 'Data Dokter', 'roles' => ['petugas', 'kepala_klinik']],
    'dokter-form' => ['file' => 'dokter-form.php', 'title' => 'Form Dokter', 'roles' => ['kepala_klinik']],
    'kunjungan' => ['file' => 'kunjungan.php', 'title' => 'Data Kunjungan', 'roles' => ['petugas', 'kepala_klinik']],
    'kunjungan-form' => ['file' => 'kunjungan-form.php', 'title' => 'Form Kunjungan', 'roles' => ['petugas']],
    'kunjungan-bukti' => ['file' => 'kunjungan-bukti.php', 'title' => 'Bukti Kunjungan', 'roles' => ['petugas', 'kepala_klinik']],
    'laporan' => ['file' => 'laporan.php', 'title' => 'Laporan Klinik', 'roles' => ['kepala_klinik']],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    $page = 'dashboard';
}
$route = $routes[$page];
require_role($route['roles']);
$pageTitle = $route['title'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/' . $route['file'];
require __DIR__ . '/includes/footer.php';
