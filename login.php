<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user'])) {
    redirect();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id_user, nama, username, password_hash, role FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id_user'], 'nama' => $user['nama'], 'username' => $user['username'], 'role' => $user['role']];
        redirect();
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk | SiKlinik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(BASE_URL) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
  <div class="login-shell">
    <section class="login-intro">
      <div class="login-brand"><span class="login-brand-mark"><i class="bi bi-heart-pulse-fill"></i></span><span>SiKlinik</span></div>
      <div class="login-intro-copy">
        <div class="section-kicker">CLINIC MANAGEMENT SYSTEM</div>
        <h1>Pelayanan klinik, lebih tertata.</h1>
        <p>Kelola data pasien, tenaga medis, dan riwayat kunjungan dari satu ruang kerja yang terintegrasi.</p>
        <div class="login-feature-list">
          <div class="login-feature"><i class="bi bi-people-fill"></i> Data pasien dan dokter terorganisasi</div>
          <div class="login-feature"><i class="bi bi-clipboard2-pulse-fill"></i> Pencatatan kunjungan lebih mudah</div>
          <div class="login-feature"><i class="bi bi-bar-chart-line-fill"></i> Ringkasan dan laporan klinik</div>
        </div>
      </div>
      <div class="login-intro-foot">© <?= date('Y') ?> SiKlinik · Klinik Pratama</div>
    </section>
    <section class="login-card">
      <div class="section-kicker mb-2">SELAMAT DATANG KEMBALI</div>
      <h2>Masuk ke akun</h2>
      <p class="muted">Gunakan akun yang telah diberikan untuk melanjutkan.</p>
      <?php if ($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Username</label><div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span><input name="username" class="form-control" placeholder="Masukkan username" required autofocus></div></div>
        <div class="mb-4"><label class="form-label">Password</label><div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span><input type="password" name="password" class="form-control" placeholder="Masukkan password" required></div></div>
        <button class="btn btn-primary w-100" type="submit">Masuk ke SiKlinik <i class="bi bi-arrow-right ms-1"></i></button>
      </form>
      <div class="login-lock-note"><i class="bi bi-shield-lock-fill"></i> Akses hanya untuk petugas dan kepala klinik.</div>
    </section>
  </div>
</body>
</html>
