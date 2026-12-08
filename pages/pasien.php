<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    if (($_SESSION['user']['role'] ?? '') !== 'petugas') { http_response_code(403); exit('Akses ditolak.'); }
    verify_csrf();
    $id = strtoupper(trim((string)($_POST['id_pasien'] ?? '')));
    try {
        $stmt = $pdo->prepare('DELETE FROM pasien WHERE id_pasien = :id');
        $stmt->execute(['id' => $id]);
        flash('success', 'Data pasien berhasil dihapus.');
    } catch (Throwable $error) {
        flash('warning', 'Pasien tidak dapat dihapus karena masih memiliki riwayat kunjungan. Riwayat medis tetap dipertahankan.');
    }
    redirect('pasien');
}

$q = trim((string)($_GET['q'] ?? ''));
$filter = (string)($_GET['filter'] ?? 'semua');
if (!in_array($filter, ['semua','lansia'], true)) $filter = 'semua';
$pageNumber = max(1, (int)($_GET['halaman'] ?? 1));
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(p.id_pasien LIKE :q_id OR p.nama LIKE :q_nama)';
    $params['q_id'] = '%' . $q . '%';
    $params['q_nama'] = '%' . $q . '%';
}
if ($filter === 'lansia') {
    $where[] = 'TIMESTAMPDIFF(YEAR, p.tgl_lahir, :acuan_filter) > 60';
    $params['acuan_filter'] = tanggal_acuan();
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM pasien p' . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pagination = pagination_data($total, $pageNumber);

// Soal 4d: usia dihitung dari tanggal lahir terhadap tanggal acuan, bukan disimpan di tabel.
$sql = 'SELECT p.id_pasien, p.nama, p.tgl_lahir, p.jenis_kelamin, p.alamat,
               TIMESTAMPDIFF(YEAR, p.tgl_lahir, :acuan_usia) AS usia
        FROM pasien p' . $whereSql . '
        ORDER BY p.nama ASC LIMIT :batas OFFSET :offset';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':acuan_usia', tanggal_acuan());
foreach ($params as $key => $value) $stmt->bindValue(':' . $key, $value);
$stmt->bindValue(':batas', $pagination['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$pasien = $stmt->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3"><div><div class="section-kicker">Master data</div><div class="muted">Kelola identitas pasien dan lihat usia berdasarkan tanggal acuan.</div></div><?php if(($_SESSION['user']['role']??'')==='petugas'): ?><a href="<?= e(app_url('pasien-form')) ?>" class="btn btn-accent">+ Pasien Baru</a><?php endif; ?></div>
<div class="card"><div class="card-body border-bottom"><form method="get" class="row g-2 align-items-end" data-auto-filter-form data-preserve-scroll><input type="hidden" name="page" value="pasien"><div class="col-md-7"><label class="form-label small fw-semibold">Cari pasien</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="ID atau nama pasien" data-auto-filter-text autocomplete="off"></div><div class="col-md-5"><label class="form-label small fw-semibold">Filter usia</label><select class="form-select" name="filter" data-auto-filter-select><option value="semua" <?= $filter==='semua'?'selected':'' ?>>Semua pasien</option><option value="lansia" <?= $filter==='lansia'?'selected':'' ?>>Lansia (&gt; 60 tahun)</option></select></div></form></div>
<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Nama Pasien</th><th>Tanggal Lahir</th><th>Usia</th><th>Jenis Kelamin</th><th>Alamat</th><th class="text-end">Aksi</th></tr></thead><tbody>
<?php if (!$pasien): ?><tr><td colspan="7" class="empty-state">Data pasien tidak ditemukan.</td></tr><?php else: foreach ($pasien as $row): ?><tr><td><span class="badge text-bg-light"><?= e($row['id_pasien']) ?></span></td><td class="fw-semibold"><a class="text-decoration-none" href="<?= e(app_url('pasien-detail',['id'=>$row['id_pasien']])) ?>"><?= e($row['nama']) ?></a></td><td><?= e(format_tanggal($row['tgl_lahir'])) ?></td><td><?= (int)$row['usia'] ?> thn <?php if ((int)$row['usia'] > 60): ?><span class="badge badge-age ms-1">Lansia</span><?php endif; ?></td><td><?= $row['jenis_kelamin']==='L'?'Laki-laki':'Perempuan' ?></td><td><?= e($row['alamat']) ?></td><td class="text-end text-nowrap">
  <a class="btn btn-sm btn-outline-secondary" href="<?= e(app_url('pasien-detail',['id'=>$row['id_pasien']])) ?>" aria-label="Lihat detail <?= e($row['nama']) ?>" title="Lihat profil dan riwayat kunjungan">
    <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
  </a>
  <?php if(($_SESSION['user']['role']??'')==='petugas'): ?>
    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('pasien-form',['id'=>$row['id_pasien']])) ?>">Ubah</a>
    <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_pasien" value="<?= e($row['id_pasien']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus pasien ini? Pasien dengan riwayat kunjungan tidak dapat dihapus.">Hapus</button></form>
  <?php endif; ?>
</td></tr><?php endforeach; endif; ?>
</tbody></table></div><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3"><span class="small muted">Total <?= $total ?> data · Maksimal 10 baris per halaman</span><?php render_pagination('pasien',$pagination['page'],$pagination['pages'],['q'=>$q,'filter'=>$filter]); ?></div></div>
