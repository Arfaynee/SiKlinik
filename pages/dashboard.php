<?php
$month = (string)($_GET['bulan'] ?? '2026-10');
if (!bulan_valid($month)) $month = '2026-10';
[$year, $monthNumber] = array_map('intval', explode('-', $month));
$startDate = sprintf('%04d-%02d-01', $year, $monthNumber);
$endDate = date('Y-m-t', strtotime($startDate));

$totalPasien = (int)$pdo->query('SELECT COUNT(*) FROM pasien')->fetchColumn();
$totalDokter = (int)$pdo->query('SELECT COUNT(*) FROM dokter')->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) AS jumlah, COALESCE(SUM(biaya),0) AS pendapatan FROM kunjungan WHERE tgl_kunjungan BETWEEN :awal AND :akhir');
$stmt->execute(['awal' => $startDate, 'akhir' => $endDate]);
$monthSummary = $stmt->fetch();

// Soal 4c: jumlah kunjungan dan pendapatan per dokter pada bulan yang dipilih.
$sqlDoctorPerformance = "SELECT d.nama_dokter, COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                                SUM(k.biaya) AS total_pendapatan
                         FROM dokter d
                         INNER JOIN kunjungan k ON k.id_dokter = d.id_dokter
                         WHERE k.tgl_kunjungan BETWEEN :awal AND :akhir
                         GROUP BY d.id_dokter, d.nama_dokter
                         ORDER BY d.nama_dokter";
$stmt = $pdo->prepare($sqlDoctorPerformance);
$stmt->execute(['awal' => $startDate, 'akhir' => $endDate]);
$kinerjaDokter = $stmt->fetchAll();

// Soal 4f: komposisi pasien berdasarkan jenis kelamin.
$komposisi = $pdo->query("SELECT jenis_kelamin, COUNT(*) AS jumlah_pasien
                          FROM pasien GROUP BY jenis_kelamin ORDER BY jenis_kelamin")->fetchAll();

// Soal 4g: lima diagnosis dengan jumlah kemunculan terbanyak.
$diagnosisTeratas = $pdo->query("SELECT diagnosa, COUNT(*) AS jumlah
                                 FROM kunjungan
                                 WHERE diagnosa IS NOT NULL AND diagnosa <> ''
                                 GROUP BY diagnosa
                                 ORDER BY jumlah DESC, diagnosa ASC
                                 LIMIT 5")->fetchAll();

// Soal 4i: dokter yang belum pernah menangani kunjungan.
$dokterBelumMenangani = $pdo->query("SELECT d.id_dokter, d.nama_dokter, d.spesialis
                                     FROM dokter d
                                     LEFT JOIN kunjungan k ON k.id_dokter = d.id_dokter
                                     WHERE k.id_kunjungan IS NULL
                                     ORDER BY d.nama_dokter")->fetchAll();

// Tren kunjungan per bulan untuk konteks visual dashboard (tahun mengikuti pemilih periode).
$stmt = $pdo->prepare("SELECT MONTH(tgl_kunjungan) AS bulan, COUNT(*) AS jumlah
                       FROM kunjungan WHERE YEAR(tgl_kunjungan) = :tahun
                       GROUP BY MONTH(tgl_kunjungan) ORDER BY MONTH(tgl_kunjungan)");
$stmt->execute(['tahun' => $year]);
$trendRows = $stmt->fetchAll();
$monthlyVisits = array_fill(1, 12, 0);
foreach ($trendRows as $trend) $monthlyVisits[(int)$trend['bulan']] = (int)$trend['jumlah'];
$monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$trendValues = array_values($monthlyVisits);

// Daftar kunjungan terbaru untuk panel operasional.
$recentVisits = $pdo->query("SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya,
                                    p.nama AS nama_pasien, d.nama_dokter, d.spesialis
                             FROM kunjungan k
                             INNER JOIN pasien p ON p.id_pasien = k.id_pasien
                             INNER JOIN dokter d ON d.id_dokter = k.id_dokter
                             ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC
                             LIMIT 4")->fetchAll();

// Ringkasan tahun terpilih dan pasien lansia (usia tidak disimpan di tabel).
$stmt = $pdo->prepare('SELECT COUNT(*) AS jumlah, COALESCE(SUM(biaya),0) AS pendapatan, COALESCE(AVG(biaya),0) AS rata_biaya FROM kunjungan WHERE YEAR(tgl_kunjungan) = :tahun');
$stmt->execute(['tahun' => $year]);
$yearSummary = $stmt->fetch();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM pasien WHERE TIMESTAMPDIFF(YEAR, tgl_lahir, :acuan) > 60');
$stmt->execute(['acuan' => tanggal_acuan()]);
$totalLansia = (int)$stmt->fetchColumn();

$labelsGender = array_map(fn($r) => $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan', $komposisi);
$dataGender = array_map(fn($r) => (int)$r['jumlah_pasien'], $komposisi);
$totalGender = array_sum($dataGender);
$maleCount = 0; $femaleCount = 0;
foreach ($komposisi as $item) {
    if ($item['jenis_kelamin'] === 'L') $maleCount = (int)$item['jumlah_pasien'];
    if ($item['jenis_kelamin'] === 'P') $femaleCount = (int)$item['jumlah_pasien'];
}
$malePercent = $totalGender > 0 ? round(($maleCount / $totalGender) * 100) : 0;
$femalePercent = $totalGender > 0 ? round(($femaleCount / $totalGender) * 100) : 0;
$maxDiagnosis = 1;
foreach ($diagnosisTeratas as $diagnosis) $maxDiagnosis = max($maxDiagnosis, (int)$diagnosis['jumlah']);
$monthTitle = format_bulan_id($startDate);
?>
<div class="dashboard-page">
  <section class="dashboard-top-layout">
    <div class="welcome-hero">
      <div class="welcome-hero-content">
        <div class="welcome-eyebrow"><span></span> SISTEM INFORMASI KLINIK</div>
        <h1>Pelayanan lebih dekat.<br><em>Data lebih terarah.</em></h1>
        <p>Kelola pasien, kunjungan, dan informasi tenaga medis dalam satu ruang kerja yang terintegrasi.</p>
        <div class="welcome-hero-actions">
          <?php if (($_SESSION['user']['role'] ?? '') === 'petugas'): ?>
            <a class="hero-primary-action" href="<?= e(app_url('kunjungan-form')) ?>"><i class="bi bi-plus-lg"></i> Daftarkan kunjungan</a>
          <?php else: ?>
            <a class="hero-primary-action" href="<?= e(app_url('laporan')) ?>"><i class="bi bi-graph-up-arrow"></i> Lihat laporan klinik</a>
          <?php endif; ?>
          <span class="hero-live-note"><i class="bi bi-shield-check"></i> Data klinik terhubung</span>
        </div>
      </div>
      <div class="hero-medical-art" aria-hidden="true">
        <div class="medical-orbit orbit-outer"></div><div class="medical-orbit orbit-inner"></div>
        <div class="medical-glow"></div>
        <div class="medical-cross"><i class="bi bi-heart-pulse-fill"></i></div>
        <div class="medical-float float-one"><i class="bi bi-plus-lg"></i></div>
        <div class="medical-float float-two"><i class="bi bi-activity"></i></div>
        <div class="medical-float float-three"><i class="bi bi-capsule"></i></div>
        <div class="medical-wave"></div>
        <div class="medical-caption"><span>CARE</span><small>WITH CLARITY</small></div>
      </div>
      <div class="hero-corner-label"><i class="bi bi-stars"></i> Klinik Pratama</div>
    </div>

    <aside class="hero-stat-stack">
      <article class="hero-stat-card hero-stat-patients">
        <div class="hero-stat-top"><span>Total pasien</span><span class="hero-stat-icon"><i class="bi bi-people-fill"></i></span></div>
        <strong><?= $totalPasien ?></strong><small>Pasien terdaftar</small><span class="mini-sparkline spark-patients"></span>
      </article>
      <article class="hero-stat-card hero-stat-visits">
        <div class="hero-stat-top"><span>Kunjungan <?= e(format_bulan_id($startDate, true)) ?></span><span class="hero-stat-icon"><i class="bi bi-calendar2-check"></i></span></div>
        <strong><?= (int)$monthSummary['jumlah'] ?></strong><small>Transaksi kunjungan</small><span class="mini-sparkline spark-visits"></span>
      </article>
      <article class="hero-stat-card hero-stat-revenue">
        <div class="hero-stat-top"><span>Pendapatan periode</span><span class="hero-stat-icon"><i class="bi bi-wallet2"></i></span></div>
        <strong><?= e(format_rupiah($monthSummary['pendapatan'])) ?></strong><small>Akumulasi biaya kunjungan</small><span class="mini-sparkline spark-revenue"></span>
      </article>
      <article class="hero-stat-card hero-stat-doctors">
        <div class="hero-stat-top"><span>Tenaga medis</span><span class="hero-stat-icon"><i class="bi bi-person-badge-fill"></i></span></div>
        <strong><?= $totalDokter ?></strong><small>Dokter terdaftar</small><span class="mini-sparkline spark-doctors"></span>
      </article>
    </aside>
  </section>

  <div class="dashboard-toolbar-row">
    <div><div class="dashboard-overline">CLINIC OVERVIEW</div><h2>Ringkasan aktivitas klinik</h2><p>Pantau pelayanan dan data penting dalam satu tampilan.</p></div>
    <form method="get" class="period-picker-form" data-preserve-scroll data-auto-dashboard-period>
      <input type="hidden" name="page" value="dashboard">
      <label for="dashboardMonth">Periode laporan</label>
      <div class="period-picker-controls"><input id="dashboardMonth" type="month" name="bulan" class="form-control" value="<?= e($month) ?>" required aria-label="Pilih bulan dan tahun laporan"></div>
    </form>
  </div>

  <section class="reference-dashboard-grid">
    <article class="reference-panel panel-trend">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">AKTIVITAS TAHUNAN</span><h3>Tren kunjungan</h3><p>Jumlah kunjungan setiap bulan pada <?= (int)$year ?>.</p></div><span class="panel-icon"><i class="bi bi-activity"></i></span></div>
      <div class="trend-chart-box"><canvas id="visitsTrendChart"></canvas></div>
      <div class="panel-bottom-note"><span class="trend-legend-dot"></span> Total kunjungan per bulan</div>
    </article>

    <article class="reference-panel panel-demographics">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">SOAL 4F · DEMOGRAFI</span><h3>Komposisi pasien</h3><p>Berdasarkan jenis kelamin.</p></div><span class="panel-icon"><i class="bi bi-pie-chart-fill"></i></span></div>
      <div class="demographics-chart"><canvas id="genderChart"></canvas><div class="demographics-center"><strong><?= $totalGender ?></strong><small>Pasien</small></div></div>
      <div class="demographics-legend">
        <div><span class="legend-swatch swatch-men"></span><span>Laki-laki</span><strong><?= $maleCount ?> <small>(<?= $malePercent ?>%)</small></strong></div>
        <div><span class="legend-swatch swatch-women"></span><span>Perempuan</span><strong><?= $femaleCount ?> <small>(<?= $femalePercent ?>%)</small></strong></div>
      </div>
    </article>

    <article class="reference-panel panel-recent-visits">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">OPERASIONAL</span><h3>Kunjungan terbaru</h3><p>Empat catatan terakhir.</p></div><a class="panel-heading-link" href="<?= e(app_url('kunjungan')) ?>">Semua <i class="bi bi-arrow-up-right"></i></a></div>
      <div class="recent-visit-list">
        <?php if (!$recentVisits): ?>
          <div class="dashboard-empty"><i class="bi bi-calendar2-x"></i><strong>Belum ada kunjungan</strong><span>Catatan baru akan muncul di sini.</span></div>
        <?php else: foreach ($recentVisits as $visit): ?>
          <a class="recent-visit-item" href="<?= e(app_url('kunjungan-bukti',['id'=>$visit['id_kunjungan']])) ?>">
            <span class="recent-visit-date"><strong><?= e(date('d', strtotime($visit['tgl_kunjungan']))) ?></strong><small><?= e(format_bulan_id($visit['tgl_kunjungan'], true)) ?></small></span>
            <span class="recent-visit-detail"><strong><?= e($visit['nama_pasien']) ?></strong><small><?= e($visit['diagnosa'] ?: 'Diagnosis belum diisi') ?> · <?= e($visit['nama_dokter']) ?></small></span>
            <i class="bi bi-chevron-right recent-visit-arrow"></i>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </article>
  </section>

  <section class="reference-dashboard-grid reference-dashboard-grid-bottom">
    <article class="reference-panel panel-performance">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">SOAL 4C · ANALISIS DOKTER</span><h3>Kinerja dokter</h3><p>Jumlah kunjungan dan pendapatan selama <?= e($monthTitle) ?>.</p></div><span class="panel-icon"><i class="bi bi-clipboard2-pulse"></i></span></div>
      <div class="table-responsive"><table class="table reference-table align-middle mb-0"><thead><tr><th>Dokter</th><th class="text-center">Kunjungan</th><th class="text-end">Pendapatan</th></tr></thead><tbody>
        <?php if (!$kinerjaDokter): ?><tr><td colspan="3" class="text-center py-4 text-muted">Belum ada kunjungan pada periode ini.</td></tr><?php else: foreach ($kinerjaDokter as $row): ?><tr><td><div class="reference-doctor-cell"><span class="reference-doctor-avatar"><i class="bi bi-person-fill"></i></span><span><?= e($row['nama_dokter']) ?></span></div></td><td class="text-center"><span class="reference-count-pill"><?= (int)$row['jumlah_kunjungan'] ?></span></td><td class="text-end fw-bold"><?= e(format_rupiah($row['total_pendapatan'])) ?></td></tr><?php endforeach; endif; ?>
      </tbody></table></div>
      <div class="reference-panel-foot"><i class="bi bi-info-circle"></i> Rekap menggunakan transaksi pada bulan yang dipilih.</div>
    </article>

    <article class="reference-panel panel-diagnosis">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">SOAL 4G · POLA PENYAKIT</span><h3>5 diagnosis teratas</h3><p>Diagnosis yang paling sering dicatat.</p></div><span class="panel-icon"><i class="bi bi-bar-chart-fill"></i></span></div>
      <div class="diagnosis-rank-list">
        <?php if (!$diagnosisTeratas): ?><div class="dashboard-empty"><i class="bi bi-clipboard2-x"></i><strong>Belum ada diagnosis</strong></div><?php else: foreach ($diagnosisTeratas as $index => $diagnosis): ?>
          <div class="diagnosis-rank-item"><span class="diagnosis-rank-number"><?= $index + 1 ?></span><div class="diagnosis-rank-info"><div><strong><?= e($diagnosis['diagnosa']) ?></strong><small><?= (int)$diagnosis['jumlah'] ?> kunjungan</small></div><span class="diagnosis-progress"><i style="width:<?= round(((int)$diagnosis['jumlah'] / $maxDiagnosis) * 100) ?>%"></i></span></div></div>
        <?php endforeach; endif; ?>
      </div>
    </article>
  </section>

  <section class="reference-bottom-grid">
    <article class="reference-panel panel-inactive-doctors">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">SOAL 4I · PEMANTAUAN</span><h3>Dokter belum menangani pasien</h3><p>Dokter yang belum memiliki riwayat kunjungan.</p></div><span class="panel-icon"><i class="bi bi-person-exclamation"></i></span></div>
      <?php if (!$dokterBelumMenangani): ?>
        <div class="inactive-doctor-empty"><span><i class="bi bi-check2-circle"></i></span><div><strong>Semua dokter sudah memiliki riwayat</strong><small>Tidak ada dokter yang belum menangani kunjungan.</small></div></div>
      <?php else: foreach ($dokterBelumMenangani as $dokter): ?>
        <div class="inactive-doctor-row"><span class="inactive-doctor-avatar"><i class="bi bi-person-fill"></i></span><div class="inactive-doctor-info"><strong><?= e($dokter['nama_dokter']) ?></strong><small><?= e($dokter['spesialis']) ?></small></div><span class="inactive-status">0 kunjungan</span></div>
      <?php endforeach; endif; ?>
    </article>

    <article class="reference-panel panel-quick-actions">
      <div class="reference-panel-heading"><div><span class="panel-eyebrow">AKSES CEPAT</span><h3>Menu operasional</h3><p>Pintasan aktivitas harian klinik.</p></div><span class="panel-icon"><i class="bi bi-lightning-charge-fill"></i></span></div>
      <div class="reference-quick-list">
        <?php if (($_SESSION['user']['role'] ?? '') === 'petugas'): ?>
          <a href="<?= e(app_url('kunjungan-form')) ?>"><span class="quick-list-icon"><i class="bi bi-calendar-plus"></i></span><span><strong>Registrasi kunjungan</strong><small>Catat pemeriksaan pasien baru</small></span><i class="bi bi-arrow-up-right"></i></a>
          <a href="<?= e(app_url('pasien-form')) ?>"><span class="quick-list-icon"><i class="bi bi-person-plus"></i></span><span><strong>Tambah pasien</strong><small>Daftarkan identitas pasien</small></span><i class="bi bi-arrow-up-right"></i></a>
        <?php endif; ?>
        <a href="<?= e(app_url('pasien')) ?>"><span class="quick-list-icon"><i class="bi bi-people"></i></span><span><strong>Direktori pasien</strong><small>Cari dan lihat profil pasien</small></span><i class="bi bi-arrow-up-right"></i></a>
        <a href="<?= e(app_url('dokter')) ?>"><span class="quick-list-icon"><i class="bi bi-person-vcard"></i></span><span><strong>Direktori dokter</strong><small>Lihat daftar tenaga medis</small></span><i class="bi bi-arrow-up-right"></i></a>
      </div>
    </article>
  </section>

  <section class="year-summary-strip">
    <div class="year-summary-heading"><span>RINGKASAN TAHUN <?= (int)$year ?></span><small>Ikhtisar keseluruhan aktivitas</small></div>
    <div class="year-summary-item"><span class="year-summary-icon"><i class="bi bi-calendar2-week"></i></span><div><small>Total kunjungan</small><strong><?= (int)$yearSummary['jumlah'] ?></strong></div></div>
    <div class="year-summary-item"><span class="year-summary-icon"><i class="bi bi-cash-stack"></i></span><div><small>Total pendapatan</small><strong><?= e(format_rupiah($yearSummary['pendapatan'])) ?></strong></div></div>
    <div class="year-summary-item"><span class="year-summary-icon"><i class="bi bi-person-heart"></i></span><div><small>Pasien lansia</small><strong><?= $totalLansia ?> pasien</strong></div></div>
    <div class="year-summary-item"><span class="year-summary-icon"><i class="bi bi-receipt"></i></span><div><small>Rata-rata biaya</small><strong><?= e(format_rupiah($yearSummary['rata_biaya'])) ?></strong></div></div>
  </section>
</div>

<script>
const trendLabels = <?= json_encode($monthLabels, JSON_UNESCAPED_UNICODE) ?>;
const trendValues = <?= json_encode($trendValues) ?>;
const genderLabels = <?= json_encode($labelsGender, JSON_UNESCAPED_UNICODE) ?>;
const genderValues = <?= json_encode($dataGender) ?>;

const trendCanvas = document.getElementById('visitsTrendChart');
if (trendCanvas && window.Chart) {
  new Chart(trendCanvas, {
    type: 'line',
    data: { labels: trendLabels, datasets: [{ label: 'Kunjungan', data: trendValues, borderColor: '#883d5d', backgroundColor: 'rgba(177, 105, 137, .16)', fill: true, tension: .38, borderWidth: 2.5, pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: '#883d5d' }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { backgroundColor: '#4b1c32', padding: 11, displayColors: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0, color: '#a28e98', stepSize: 1 }, grid: { color: '#f2e9ed', drawBorder: false } }, x: { ticks: { color: '#a28e98' }, grid: { display: false } } } }
  });
}
const genderCanvas = document.getElementById('genderChart');
if (genderCanvas && window.Chart) {
  new Chart(genderCanvas, {
    type: 'doughnut',
    data: { labels: genderLabels, datasets: [{ data: genderValues, backgroundColor: ['#6d2948', '#c77f9b'], borderWidth: 0, hoverOffset: 5 }] },
    options: { maintainAspectRatio: false, cutout: '76%', plugins: { legend: { display: false }, tooltip: { backgroundColor: '#4b1c32', padding: 11 } } }
  });
}
</script>
