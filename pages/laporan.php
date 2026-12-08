<?php
$tahun=(string)($_GET['tahun']??substr(tanggal_acuan(),0,4));if(!tahun_valid($tahun))$tahun=substr(tanggal_acuan(),0,4);
$awal=$tahun.'-01-01';$akhir=$tahun.'-12-31';
// Soal 4h: rata-rata biaya kunjungan setiap spesialisasi, dibulatkan tanpa desimal.
$sqlAverage="SELECT d.spesialis, ROUND(AVG(k.biaya),0) AS rata_biaya
             FROM dokter d INNER JOIN kunjungan k ON k.id_dokter=d.id_dokter
             GROUP BY d.spesialis ORDER BY rata_biaya DESC";
$rataBiaya=$pdo->query($sqlAverage)->fetchAll();
// Soal 4j: pasien dengan lebih dari tiga kunjungan pada tahun yang dipilih.
$sqlRegular="SELECT p.nama, COUNT(k.id_kunjungan) AS jumlah_kunjungan, SUM(k.biaya) AS total_biaya
             FROM pasien p INNER JOIN kunjungan k ON k.id_pasien=p.id_pasien
             WHERE k.tgl_kunjungan BETWEEN :awal AND :akhir
             GROUP BY p.id_pasien,p.nama
             HAVING COUNT(k.id_kunjungan)>3
             ORDER BY jumlah_kunjungan DESC,p.nama";
$stmt=$pdo->prepare($sqlRegular);$stmt->execute(['awal'=>$awal,'akhir'=>$akhir]);$pasienRutin=$stmt->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><div class="section-kicker">Analisis klinik</div><div class="muted">Laporan agregasi sesuai latihan query SQL.</div></div><form method="get" class="d-flex gap-2 align-items-end"><input type="hidden" name="page" value="laporan"><div><label class="form-label small fw-semibold">Tahun laporan</label><select name="tahun" class="form-select"><?php for($y=(int)substr(tanggal_acuan(),0,4);$y>=2020;$y--): ?><option value="<?= $y ?>" <?= (string)$y===$tahun?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select></div><button class="btn btn-primary">Terapkan</button></form></div>
<div class="row g-3"><div class="col-xl-6"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Rata-rata Biaya per Spesialis</span><span class="badge badge-soft">4h</span></div><div class="table-responsive"><table class="table"><thead><tr><th>Spesialis</th><th class="text-end">Rata-rata Biaya</th></tr></thead><tbody><?php if(!$rataBiaya): ?><tr><td colspan="2" class="empty-state">Belum ada data biaya.</td></tr><?php else: foreach($rataBiaya as $row): ?><tr><td class="fw-semibold"><?= e($row['spesialis']) ?></td><td class="text-end fw-bold"><?= e(format_rupiah($row['rata_biaya'])) ?></td></tr><?php endforeach; endif; ?></tbody></table></div><div class="p-3 small-help">Menggunakan AVG(biaya) dan ROUND(..., 0), diurutkan dari rata-rata tertinggi.</div></div></div>
<div class="col-xl-6"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Pasien Rutin Tahun <?= e($tahun) ?></span><span class="badge badge-soft">4j</span></div><div class="table-responsive"><table class="table"><thead><tr><th>Nama Pasien</th><th class="text-end">Kunjungan</th><th class="text-end">Total Biaya</th></tr></thead><tbody><?php if(!$pasienRutin): ?><tr><td colspan="3" class="empty-state">Belum ada pasien dengan lebih dari 3 kunjungan pada tahun ini.</td></tr><?php else: foreach($pasienRutin as $row): ?><tr><td class="fw-semibold"><?= e($row['nama']) ?></td><td class="text-end"><?= (int)$row['jumlah_kunjungan'] ?></td><td class="text-end fw-semibold"><?= e(format_rupiah($row['total_biaya'])) ?></td></tr><?php endforeach; endif; ?></tbody></table></div><div class="p-3 small-help">Hanya pasien dengan jumlah kunjungan lebih dari 3 kali dalam tahun yang dipilih.</div></div></div></div>
