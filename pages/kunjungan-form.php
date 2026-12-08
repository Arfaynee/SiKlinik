<?php
$id=(int)($_GET['id']??0);$isEdit=$id>0;
$data=['id_pasien'=>(string)($_GET['id_pasien']??''),'id_dokter'=>'','tgl_kunjungan'=>tanggal_acuan(),'diagnosa'=>'','biaya'=>''];
if($isEdit){$stmt=$pdo->prepare('SELECT id_kunjungan,id_pasien,id_dokter,tgl_kunjungan,diagnosa,biaya FROM kunjungan WHERE id_kunjungan=:id');$stmt->execute(['id'=>$id]);$found=$stmt->fetch();if(!$found){flash('warning','Data kunjungan tidak ditemukan.');redirect('kunjungan');}$data=$found;}
$pasienOptions=$pdo->query('SELECT id_pasien,nama FROM pasien ORDER BY nama')->fetchAll();$dokterOptions=$pdo->query('SELECT id_dokter,nama_dokter,spesialis FROM dokter ORDER BY nama_dokter')->fetchAll();$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $data=['id_pasien'=>trim((string)($_POST['id_pasien']??'')),'id_dokter'=>trim((string)($_POST['id_dokter']??'')),'tgl_kunjungan'=>trim((string)($_POST['tgl_kunjungan']??'')),'diagnosa'=>trim((string)($_POST['diagnosa']??'')),'biaya'=>trim((string)($_POST['biaya']??''))];
 if($data['id_pasien']==='')$errors[]='Pilih pasien terlebih dahulu.';
 if($data['id_dokter']==='')$errors[]='Pilih dokter yang menangani.';
 if($data['tgl_kunjungan']===''||!strtotime($data['tgl_kunjungan'])||$data['tgl_kunjungan']>tanggal_acuan())$errors[]='Tanggal kunjungan wajib valid dan tidak boleh melewati tanggal acuan.';
 if($data['diagnosa']===''||text_length($data['diagnosa'])>50)$errors[]='Diagnosis wajib diisi dan maksimal 50 karakter.';
 $biayaNumeric=is_numeric($data['biaya'])?(float)$data['biaya']:0;
 if($biayaNumeric<=0)$errors[]='Biaya kunjungan wajib lebih dari 0.';
 if(!$errors){
  try{
   if($isEdit){
    $pdo->beginTransaction();
    $stmt=$pdo->prepare('SELECT id_pasien,id_dokter,tgl_kunjungan,diagnosa,biaya FROM kunjungan WHERE id_kunjungan=:id FOR UPDATE');$stmt->execute(['id'=>$id]);$old=$stmt->fetch();
    if(!$old)throw new RuntimeException('Data kunjungan tidak ditemukan.');
    $stmt=$pdo->prepare('UPDATE kunjungan SET id_pasien=:pasien,id_dokter=:dokter,tgl_kunjungan=:tgl,diagnosa=:diagnosa,biaya=:biaya WHERE id_kunjungan=:id');
    $stmt->execute(['pasien'=>$data['id_pasien'],'dokter'=>$data['id_dokter'],'tgl'=>$data['tgl_kunjungan'],'diagnosa'=>$data['diagnosa'],'biaya'=>$biayaNumeric,'id'=>$id]);
    $stmt=$pdo->prepare('INSERT INTO log_perubahan_kunjungan (id_kunjungan,id_user,data_lama,data_baru) VALUES (:id,:user,:lama,:baru)');
    $stmt->execute(['id'=>$id,'user'=>$_SESSION['user']['id']??null,'lama'=>json_encode($old,JSON_UNESCAPED_UNICODE),'baru'=>json_encode($data,JSON_UNESCAPED_UNICODE)]);
    $pdo->commit();flash('success','Koreksi kunjungan berhasil disimpan dan waktu koreksi dicatat.');
   }else{
    $stmt=$pdo->prepare('INSERT INTO kunjungan (id_pasien,id_dokter,tgl_kunjungan,diagnosa,biaya) VALUES (:pasien,:dokter,:tgl,:diagnosa,:biaya)');
    $stmt->execute(['pasien'=>$data['id_pasien'],'dokter'=>$data['id_dokter'],'tgl'=>$data['tgl_kunjungan'],'diagnosa'=>$data['diagnosa'],'biaya'=>$biayaNumeric]);
    $newId=(int)$pdo->lastInsertId();flash('success','Kunjungan berhasil diregistrasi. Bukti kunjungan siap dicetak.');redirect('kunjungan-bukti',['id'=>$newId]);
   }
   redirect('kunjungan');
  }catch(Throwable $error){if($pdo->inTransaction())$pdo->rollBack();$errors[]=friendly_db_error($error);}
 }
}
?>
<div class="row justify-content-center"><div class="col-xl-8"><div class="card"><div class="card-header"><?= $isEdit?'Koreksi Data Kunjungan':'Registrasi Kunjungan Baru' ?></div><div class="card-body">
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if(!$pasienOptions||!$dokterOptions): ?><div class="alert alert-warning">Data pasien dan dokter harus tersedia sebelum kunjungan dicatat.</div><?php endif; ?>
<form method="post"><?= csrf_field() ?><div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold">Pasien</label><select name="id_pasien" class="form-select" required><option value="">Pilih pasien</option><?php foreach($pasienOptions as $p): ?><option value="<?= e($p['id_pasien']) ?>" <?= $data['id_pasien']===$p['id_pasien']?'selected':'' ?>><?= e($p['id_pasien'].' – '.$p['nama']) ?></option><?php endforeach; ?></select><div class="small-help">Pasien belum terdaftar? Tambahkan melalui menu Pasien terlebih dahulu.</div></div><div class="col-md-6"><label class="form-label fw-semibold">Dokter</label><select name="id_dokter" class="form-select" required><option value="">Pilih dokter</option><?php foreach($dokterOptions as $d): ?><option value="<?= e($d['id_dokter']) ?>" <?= $data['id_dokter']===$d['id_dokter']?'selected':'' ?>><?= e($d['nama_dokter'].' – '.$d['spesialis']) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label fw-semibold">Tanggal Kunjungan</label><input type="date" name="tgl_kunjungan" class="form-control" max="<?= e(tanggal_acuan()) ?>" required value="<?= e($data['tgl_kunjungan']) ?>"></div><div class="col-md-6"><label class="form-label fw-semibold">Biaya (Rp)</label><input type="number" name="biaya" class="form-control" min="1" step="1" required value="<?= e($data['biaya']) ?>" placeholder="150000"></div><div class="col-12"><label class="form-label fw-semibold">Diagnosis</label><input name="diagnosa" class="form-control" maxlength="50" required value="<?= e($data['diagnosa']) ?>" placeholder="Contoh: ISPA"></div></div><div class="d-flex justify-content-between align-items-center mt-4"><div class="small-help"><?= $isEdit?'Perubahan akan dicatat pada log koreksi.':'Data kunjungan tidak dapat dihapus setelah disimpan.' ?></div><div class="d-flex gap-2"><a href="<?= e(app_url('kunjungan')) ?>" class="btn btn-light">Batal</a><button class="btn btn-primary" <?= !$pasienOptions||!$dokterOptions?'disabled':'' ?>>Simpan Kunjungan</button></div></div></form></div></div></div></div>
