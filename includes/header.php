<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $_GET['page'] ?? 'dashboard';
$userName = $_SESSION['user']['nama'] ?? 'Pengguna';
$userRole = current_role_label();
$initial = strtoupper(function_exists('mb_substr') ? mb_substr(trim($userName), 0, 1, 'UTF-8') : substr(trim($userName), 0, 1));
$flashMessage = take_flash();
$isKepala = (($_SESSION['user']['role'] ?? '') === 'kepala_klinik');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | SiKlinik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(BASE_URL) ?>/assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
</head>
<body class="clinic-app-body">
<div class="app-shell app-shell-horizontal">
  <header class="site-header">
    <div class="site-header-main">
      <a class="sidebar-brand" href="<?= e(app_url()) ?>" aria-label="SiKlinik - Dashboard">
        <span class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
        <span class="brand-copy"><strong>SiKlinik</strong><small>Clinic workspace</small></span>
      </a>

      <nav class="top-navigation" aria-label="Navigasi utama">
        <div class="topnav-section topnav-workspace">
          <span class="topnav-section-label">WORKSPACE</span>
          <div class="topnav-section-links">
            <a class="nav-link-side <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= e(app_url('dashboard')) ?>" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>
              <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>
          </div>
        </div>

        <div class="topnav-section topnav-operasional">
          <span class="topnav-section-label">OPERASIONAL</span>
          <div class="topnav-section-links">
            <a class="nav-link-side <?= in_array($activePage, ['pasien','pasien-form','pasien-detail'], true) ? 'active' : '' ?>" href="<?= e(app_url('pasien')) ?>" <?= in_array($activePage, ['pasien','pasien-form','pasien-detail'], true) ? 'aria-current="page"' : '' ?>>
              <i class="bi bi-people-fill"></i><span>Pasien</span>
            </a>
            <a class="nav-link-side <?= in_array($activePage, ['dokter','dokter-form'], true) ? 'active' : '' ?>" href="<?= e(app_url('dokter')) ?>" <?= in_array($activePage, ['dokter','dokter-form'], true) ? 'aria-current="page"' : '' ?>>
              <i class="bi bi-person-badge-fill"></i><span>Dokter</span>
            </a>
            <a class="nav-link-side <?= in_array($activePage, ['kunjungan','kunjungan-form','kunjungan-bukti'], true) ? 'active' : '' ?>" href="<?= e(app_url('kunjungan')) ?>" <?= in_array($activePage, ['kunjungan','kunjungan-form','kunjungan-bukti'], true) ? 'aria-current="page"' : '' ?>>
              <i class="bi bi-calendar2-heart-fill"></i><span>Kunjungan</span>
            </a>
          </div>
        </div>

        <?php if ($isKepala): ?>
          <div class="topnav-section topnav-analitik">
            <span class="topnav-section-label">ANALITIK</span>
            <div class="topnav-section-links">
              <a class="nav-link-side <?= $activePage === 'laporan' ? 'active' : '' ?>" href="<?= e(app_url('laporan')) ?>" <?= $activePage === 'laporan' ? 'aria-current="page"' : '' ?>>
                <i class="bi bi-bar-chart-line-fill"></i><span>Laporan</span>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </nav>

      <div class="header-service-actions">
        <div class="header-service-copy">
          <span class="header-service-icon"><i class="bi bi-stars"></i></span>
          <span><strong>Pelayanan lebih teratur</strong><small>Semua data pasien dan kunjungan tercatat dalam satu ruang kerja.</small></span>
        </div>
        <a class="header-appointment-link" href="<?= e(app_url('kunjungan-form')) ?>"><i class="bi bi-plus-lg"></i><span>Buat kunjungan</span><i class="bi bi-arrow-up-right"></i></a>
      </div>
    </div>

    <div class="site-header-tools">
      <div class="site-header-tools-inner">
        <form class="topbar-search" method="get" action="<?= e(BASE_URL) ?>/index.php" role="search">
          <input type="hidden" name="page" value="pasien">
          <i class="bi bi-search"></i>
          <input type="search" name="q" placeholder="Cari pasien berdasarkan nama atau ID..." aria-label="Cari pasien">
          <kbd>⌘ K</kbd>
        </form>

        <span class="header-project-note"><i class="bi bi-shield-check"></i> SiKlinik · Basis Data Lanjut</span>
        <div class="header-date-info" aria-label="Tanggal acuan dan mode aplikasi">
          <span class="header-date-icon"><i class="bi bi-calendar3"></i></span>
          <span class="header-date-copy"><small>TANGGAL ACUAN</small><strong><?= e(format_tanggal(tanggal_acuan())) ?></strong></span>
          <span class="header-mode"><span class="status-dot"></span><?= DEMO_MODE ? 'Mode Demo' : 'Mode Produksi' ?></span>
        </div>
        <a class="topbar-icon-button" href="<?= e(app_url('kunjungan')) ?>" aria-label="Lihat kunjungan terbaru" title="Kunjungan"><i class="bi bi-bell"></i><span class="notification-dot"></span></a>
        <span class="topbar-divider"></span>
        <div class="topbar-user">
          <span class="user-avatar"><?= e($initial) ?></span>
          <span class="user-meta"><strong><?= e($userName) ?></strong><small><?= e($userRole) ?></small></span>
        </div>
        <a class="logout-link" href="<?= e(BASE_URL) ?>/logout.php" title="Keluar"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></a>
      </div>
    </div>
  </header>

  <div class="app-main">
    <main class="main-content">
      <?php if ($activePage !== 'dashboard'): ?>
        <div class="content-heading">
          <div>
            <div class="eyebrow"><a href="<?= e(app_url('dashboard')) ?>">Workspace</a><i class="bi bi-chevron-right"></i><?= e($pageTitle) ?></div>
            <h1><?= e($pageTitle) ?></h1>
            <p class="page-heading-subtitle">Kelola informasi klinik dengan data yang terhubung dan mudah ditelusuri.</p>
          </div>
          <div class="heading-date"><i class="bi bi-calendar-check"></i><span><?= e(format_tanggal(tanggal_acuan())) ?></span></div>
        </div>
      <?php endif; ?>

      <?php if ($flashMessage): ?>
        <div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
