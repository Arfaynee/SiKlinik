<?php
$q = trim((string)($_GET['q'] ?? ''));
$month = trim((string)($_GET['bulan'] ?? ''));
$monthInvalid = $month !== '' && !bulan_valid($month);
$selectedMonthNumber = '';
$referenceYear = (int)substr(tanggal_acuan(), 0, 4);
$selectedYear = (string)$referenceYear;
if ($month !== '' && !$monthInvalid) {
    $selectedYear = substr($month, 0, 4);
    $selectedMonthNumber = substr($month, 5, 2);
}
$monthOptions = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
    '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
];
$yearOptions = range(max(1900, $referenceYear - 5), min(2100, $referenceYear + 1));
if (!in_array((int)$selectedYear, $yearOptions, true)) {
    $yearOptions[] = (int)$selectedYear;
}
rsort($yearOptions);
$pageNumber = max(1, (int)($_GET['halaman'] ?? 1));
$where = [];
$params = [];

// Pencarian kunjungan berdasarkan nama pasien, nama dokter, diagnosis, atau ID kunjungan.
if ($q !== '') {
    $where[] = '(p.nama LIKE :q_nama OR d.nama_dokter LIKE :q_dokter OR k.diagnosa LIKE :q_diagnosa OR CAST(k.id_kunjungan AS CHAR) LIKE :q_id)';
    $searchTerm = '%' . $q . '%';
    $params['q_nama'] = $searchTerm;
    $params['q_dokter'] = $searchTerm;
    $params['q_diagnosa'] = $searchTerm;
    $params['q_id'] = $searchTerm;
}

// Filter bulan memakai rentang [tanggal awal bulan, tanggal awal bulan berikutnya).
// Cara ini memastikan pilihan Januari hanya mengambil data pada Januari, bukan semua bulan.
if ($monthInvalid) {
    // Jangan diam-diam menghapus filter yang tidak valid karena itu dapat menampilkan semua data.
    $where[] = '1 = 0';
} elseif ($month !== '') {
    $monthStart = DateTimeImmutable::createFromFormat('!Y-m-d', $month . '-01');
    if ($monthStart instanceof DateTimeImmutable) {
        $nextMonthStart = $monthStart->modify('first day of next month');
        $where[] = 'k.tgl_kunjungan >= :tanggal_awal AND k.tgl_kunjungan < :tanggal_awal_bulan_berikutnya';
        $params['tanggal_awal'] = $monthStart->format('Y-m-d');
        $params['tanggal_awal_bulan_berikutnya'] = $nextMonthStart->format('Y-m-d');
    } else {
        $monthInvalid = true;
        $where[] = '1 = 0';
    }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$base = ' FROM kunjungan k
          INNER JOIN pasien p ON p.id_pasien = k.id_pasien
          INNER JOIN dokter d ON d.id_dokter = k.id_dokter';

$countStmt = $pdo->prepare('SELECT COUNT(*)' . $base . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pagination = pagination_data($total, $pageNumber);

$sql = 'SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya,
               p.id_pasien, p.nama AS nama_pasien,
               d.nama_dokter, d.spesialis'
     . $base . $whereSql . '
       ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC
       LIMIT :batas OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':batas', $pagination['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div>
    <div class="section-kicker">Transaksi klinik</div>
    <div class="muted">Catat kunjungan, biaya, diagnosis, dan koreksi bila diperlukan.</div>
  </div>
  <?php if (($_SESSION['user']['role'] ?? '') === 'petugas'): ?>
    <a href="<?= e(app_url('kunjungan-form')) ?>" class="btn btn-accent">+ Registrasi Kunjungan</a>
  <?php endif; ?>
</div>

<div class="card">
  <div class="card-body border-bottom">
    <form method="get" class="row g-2 align-items-end" data-auto-filter-form data-preserve-scroll>
      <input type="hidden" name="page" value="kunjungan">
      <input type="hidden" name="halaman" value="1">
      <input id="kunjunganMonthValue" type="hidden" name="bulan" value="<?= e($month) ?>">
      <div class="col-md-6">
        <label class="form-label small fw-semibold" for="kunjunganSearch">Cari kunjungan</label>
        <input
          id="kunjunganSearch"
          class="form-control"
          name="q"
          value="<?= e($q) ?>"
          placeholder="Nama pasien, dokter, diagnosis, atau ID"
          autocomplete="off"
          data-auto-filter-text
        >
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold" for="kunjunganMonthSelect">Bulan</label>
        <select id="kunjunganMonthSelect" class="form-select" aria-label="Pilih bulan kunjungan" data-month-select>
          <option value="">Pilih bulan</option>
          <?php foreach ($monthOptions as $number => $label): ?>
            <option value="<?= e($number) ?>" <?= $selectedMonthNumber === $number ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold" for="kunjunganYearSelect">Tahun</label>
        <select id="kunjunganYearSelect" class="form-select" aria-label="Pilih tahun kunjungan" data-year-select>
          <?php foreach ($yearOptions as $yearOption): ?>
            <option value="<?= (int)$yearOption ?>" <?= (string)$yearOption === $selectedYear ? 'selected' : '' ?>><?= (int)$yearOption ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
    <?php if ($monthInvalid): ?>
      <div class="alert alert-warning mt-3 mb-0" role="alert">Format bulan tidak valid. Silakan pilih bulan kembali.</div>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th>
          <th>Diagnosis</th><th class="text-end">Biaya</th><th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7" class="empty-state">Tidak ada data kunjungan untuk pencarian atau bulan yang dipilih.</td></tr>
        <?php else: foreach ($rows as $row): ?>
          <tr>
            <td>#<?= (int)$row['id_kunjungan'] ?></td>
            <td><?= e(format_tanggal($row['tgl_kunjungan'])) ?></td>
            <td>
              <a class="fw-semibold text-decoration-none" href="<?= e(app_url('pasien-detail', ['id' => $row['id_pasien']])) ?>"><?= e($row['nama_pasien']) ?></a>
              <div class="small-help"><?= e($row['id_pasien']) ?></div>
            </td>
            <td><?= e($row['nama_dokter']) ?><div class="small-help"><?= e($row['spesialis']) ?></div></td>
            <td><?= e($row['diagnosa'] ?: '-') ?></td>
            <td class="text-end fw-semibold"><?= e(format_rupiah($row['biaya'])) ?></td>
            <td class="text-end text-nowrap">
              <?php if (($_SESSION['user']['role'] ?? '') === 'petugas'): ?>
                <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= e(app_url('kunjungan-bukti', ['id' => $row['id_kunjungan']])) ?>">Bukti</a>
                <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('kunjungan-form', ['id' => $row['id_kunjungan']])) ?>">Koreksi</a>
              <?php else: ?>
                <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= e(app_url('kunjungan-bukti', ['id' => $row['id_kunjungan']])) ?>">Bukti</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
    <span class="small muted">Total <?= $total ?> kunjungan · Data kunjungan tidak dapat dihapus</span>
    <?php render_pagination('kunjungan', $pagination['page'], $pagination['pages'], ['q' => $q, 'bulan' => $month]); ?>
  </div>
</div>
