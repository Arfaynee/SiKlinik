<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    if (($_SESSION['user']['role'] ?? '') !== 'kepala_klinik') { http_response_code(403); exit('Akses ditolak.'); }
    verify_csrf();
    $id = strtoupper(trim((string)($_POST['id_dokter'] ?? '')));
    try {
        $stmt = $pdo->prepare('DELETE FROM dokter WHERE id_dokter=:id');
        $stmt->execute(['id'=>$id]);
        flash('success','Data dokter berhasil dihapus.');
    } catch (Throwable $error) {
        flash('warning','Dokter tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
    }
    redirect('dokter');
}
$q = trim((string)($_GET['q'] ?? ''));
$specialty = trim((string)($_GET['spesialis'] ?? ''));
$pageNumber = max(1,(int)($_GET['halaman'] ?? 1));
$specialties = $pdo->query('SELECT DISTINCT spesialis FROM dokter ORDER BY spesialis')->fetchAll(PDO::FETCH_COLUMN);
// Soal 4a: daftar dokter disaring menggunakan klausa WHERE berdasarkan spesialisasi.
$where=[]; $params=[];
if ($q!=='') { $where[]='(id_dokter LIKE :q_id OR nama_dokter LIKE :q_nama)'; $params['q_id']='%'.$q.'%'; $params['q_nama']='%'.$q.'%'; }
if ($specialty!=='') { $where[]='spesialis=:spesialis'; $params['spesialis']=$specialty; }
$whereSql=$where?' WHERE '.implode(' AND ',$where):'';
$countStmt=$pdo->prepare('SELECT COUNT(*) FROM dokter'.$whereSql); $countStmt->execute($params); $total=(int)$countStmt->fetchColumn();
$pagination=pagination_data($total,$pageNumber);
$sql='SELECT id_dokter,nama_dokter,spesialis FROM dokter'.$whereSql.' ORDER BY nama_dokter LIMIT :batas OFFSET :offset';
$stmt=$pdo->prepare($sql); foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v); $stmt->bindValue(':batas',$pagination['per_page'],PDO::PARAM_INT); $stmt->bindValue(':offset',$pagination['offset'],PDO::PARAM_INT); $stmt->execute(); $dokter=$stmt->fetchAll();

// Soal 4e: hitung pasien berbeda yang ditangani tiap dokter.
$dokterAktif=$pdo->query("SELECT d.nama_dokter, COUNT(DISTINCT k.id_pasien) AS jumlah_pasien
                          FROM dokter d INNER JOIN kunjungan k ON k.id_dokter=d.id_dokter
                          GROUP BY d.id_dokter,d.nama_dokter
                          HAVING COUNT(DISTINCT k.id_pasien)>2
                          ORDER BY jumlah_pasien DESC")->fetchAll();
// Soal 4i: dokter yang tidak memiliki satu pun kunjungan.
$dokterBelum=$pdo->query("SELECT d.id_dokter,d.nama_dokter,d.spesialis
                          FROM dokter d LEFT JOIN kunjungan k ON k.id_dokter=d.id_dokter
                          WHERE k.id_kunjungan IS NULL ORDER BY d.nama_dokter")->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3"><div><div class="section-kicker">Master data dokter</div><div class="muted">Cari dokter dan filter berdasarkan spesialisasi (Soal 4a).</div></div><?php if(($_SESSION['user']['role']??'')==='kepala_klinik'): ?><a href="<?= e(app_url('dokter-form')) ?>" class="btn btn-accent">+ Dokter Baru</a><?php endif; ?></div>
<div class="card mb-4"><div class="card-body border-bottom"><form method="get" class="row g-3 align-items-end"><input type="hidden" name="page" value="dokter"><input type="hidden" name="halaman" value="1"><div class="col-md-6"><label class="form-label small fw-semibold">Cari dokter</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="ID atau nama dokter" aria-label="Cari dokter berdasarkan ID atau nama"></div><div class="col-md-6"><label class="form-label small fw-semibold">Spesialisasi</label><select class="form-select" name="spesialis" data-auto-submit-filter aria-label="Filter spesialisasi dokter"><option value="">Semua spesialis</option><?php foreach($specialties as $s): ?><option value="<?= e($s) ?>" <?= $specialty===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></div></form></div>
<div class="table-responsive"><table class="table"><thead><tr><th>ID Dokter</th><th>Nama Dokter</th><th>Spesialisasi</th><th class="text-end">Aksi</th></tr></thead><tbody><?php if(!$dokter): ?><tr><td colspan="4" class="empty-state">Data dokter tidak ditemukan.</td></tr><?php else: foreach($dokter as $row): ?><tr><td><span class="badge text-bg-light"><?= e($row['id_dokter']) ?></span></td><td class="fw-semibold"><?= e($row['nama_dokter']) ?></td><td><?= e($row['spesialis']) ?></td><td class="text-end text-nowrap"><?php if(($_SESSION['user']['role']??'')==='kepala_klinik'): ?><a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('dokter-form',['id'=>$row['id_dokter']])) ?>">Ubah</a> <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_dokter" value="<?= e($row['id_dokter']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus dokter ini? Dokter yang pernah menangani kunjungan tidak dapat dihapus.">Hapus</button></form><?php else: ?><span class="small muted">Lihat</span><?php endif; ?></td></tr><?php endforeach; endif; ?></tbody></table></div><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3"><span class="small muted">Total <?= $total ?> dokter · Maksimal 10 baris per halaman</span><?php render_pagination('dokter',$pagination['page'],$pagination['pages'],['q'=>$q,'spesialis'=>$specialty]); ?></div></div>
<div class="row g-3 mt-1"><div class="col-lg-6"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Dokter dengan Lebih dari 2 Pasien Berbeda</span><span class="badge badge-soft">4e</span></div><div class="table-responsive"><table class="table"><thead><tr><th>Nama Dokter</th><th class="text-end">Jumlah Pasien</th></tr></thead><tbody><?php if(!$dokterAktif): ?><tr><td colspan="2" class="empty-state">Belum ada dokter yang memenuhi kriteria.</td></tr><?php else: foreach($dokterAktif as $row): ?><tr><td><?= e($row['nama_dokter']) ?></td><td class="text-end fw-bold"><?= (int)$row['jumlah_pasien'] ?></td></tr><?php endforeach; endif; ?></tbody></table></div></div></div><div class="col-lg-6"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Belum Pernah Menangani Kunjungan</span><span class="badge badge-soft">4i</span></div><div class="table-responsive"><table class="table"><thead><tr><th>Nama Dokter</th><th>Spesialis</th></tr></thead><tbody><?php if(!$dokterBelum): ?><tr><td colspan="2" class="empty-state">Semua dokter sudah menangani kunjungan.</td></tr><?php else: foreach($dokterBelum as $row): ?><tr><td class="fw-semibold"><?= e($row['nama_dokter']) ?></td><td><?= e($row['spesialis']) ?></td></tr><?php endforeach; endif; ?></tbody></table></div></div></div></div>
