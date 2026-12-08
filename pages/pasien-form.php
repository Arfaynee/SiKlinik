<?php
$id = strtoupper(trim((string)($_GET['id'] ?? '')));
$isEdit = $id !== '';
$data = ['id_pasien'=>'','nama'=>'','tgl_lahir'=>'','jenis_kelamin'=>'L','alamat'=>''];
if ($isEdit) {
    $stmt = $pdo->prepare('SELECT id_pasien,nama,tgl_lahir,jenis_kelamin,alamat FROM pasien WHERE id_pasien=:id');
    $stmt->execute(['id'=>$id]);
    $found = $stmt->fetch();
    if (!$found) { flash('warning','Data pasien tidak ditemukan.'); redirect('pasien'); }
    $data = $found;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
        'id_pasien' => strtoupper(trim((string)($_POST['id_pasien'] ?? ''))),
        'nama' => trim((string)($_POST['nama'] ?? '')),
        'tgl_lahir' => trim((string)($_POST['tgl_lahir'] ?? '')),
        'jenis_kelamin' => (string)($_POST['jenis_kelamin'] ?? ''),
        'alamat' => trim((string)($_POST['alamat'] ?? '')),
    ];
    if (!$isEdit && !preg_match('/^[A-Z0-9]{4}$/', $data['id_pasien'])) $errors[] = 'ID pasien wajib terdiri dari 4 karakter, contoh P007.';
    if ($data['nama']==='' || text_length($data['nama'])>50) $errors[] = 'Nama wajib diisi dan maksimal 50 karakter.';
    if ($data['tgl_lahir']==='' || !strtotime($data['tgl_lahir']) || $data['tgl_lahir']>tanggal_acuan()) $errors[] = 'Tanggal lahir wajib valid dan tidak boleh melewati tanggal acuan.';
    if (!in_array($data['jenis_kelamin'], ['L','P'], true)) $errors[] = 'Pilih jenis kelamin yang valid.';
    if (text_length($data['alamat'])>100) $errors[] = 'Alamat maksimal 100 karakter.';
    if (!$errors) {
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare('UPDATE pasien SET nama=:nama,tgl_lahir=:tgl,jenis_kelamin=:jk,alamat=:alamat WHERE id_pasien=:id');
                $stmt->execute(['nama'=>$data['nama'],'tgl'=>$data['tgl_lahir'],'jk'=>$data['jenis_kelamin'],'alamat'=>$data['alamat'] ?: null,'id'=>$id]);
                flash('success','Data pasien berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO pasien (id_pasien,nama,tgl_lahir,jenis_kelamin,alamat) VALUES (:id,:nama,:tgl,:jk,:alamat)');
                $stmt->execute(['id'=>$data['id_pasien'],'nama'=>$data['nama'],'tgl'=>$data['tgl_lahir'],'jk'=>$data['jenis_kelamin'],'alamat'=>$data['alamat'] ?: null]);
                flash('success','Pasien baru berhasil ditambahkan.');
            }
            redirect('pasien');
        } catch (Throwable $error) { $errors[] = friendly_db_error($error); }
    }
}
?>
<div class="row justify-content-center"><div class="col-xl-8"><div class="card"><div class="card-header"><?= $isEdit?'Ubah Data Pasien':'Tambah Pasien Baru' ?></div><div class="card-body">
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" novalidate><?= csrf_field() ?><div class="row g-3"><div class="col-md-4"><label class="form-label fw-semibold">ID Pasien</label><input name="id_pasien" class="form-control" maxlength="4" value="<?= e($data['id_pasien']) ?>" <?= $isEdit?'readonly':'required' ?> placeholder="P007"><div class="small-help">Format 4 karakter, misalnya P001.</div></div><div class="col-md-8"><label class="form-label fw-semibold">Nama Lengkap</label><input name="nama" class="form-control" maxlength="50" required value="<?= e($data['nama']) ?>"></div><div class="col-md-6"><label class="form-label fw-semibold">Tanggal Lahir</label><input type="date" name="tgl_lahir" class="form-control" max="<?= e(tanggal_acuan()) ?>" required value="<?= e($data['tgl_lahir']) ?>"></div><div class="col-md-6"><label class="form-label fw-semibold">Jenis Kelamin</label><select name="jenis_kelamin" class="form-select" required><option value="L" <?= $data['jenis_kelamin']==='L'?'selected':'' ?>>Laki-laki</option><option value="P" <?= $data['jenis_kelamin']==='P'?'selected':'' ?>>Perempuan</option></select></div><div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="alamat" class="form-control" maxlength="100" rows="2"><?= e($data['alamat']) ?></textarea></div></div><div class="d-flex justify-content-end gap-2 mt-4"><a href="<?= e(app_url('pasien')) ?>" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan Data</button></div></form></div></div></div></div>
