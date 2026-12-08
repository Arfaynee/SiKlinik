<?php
$id=strtoupper(trim((string)($_GET['id']??''))); $isEdit=$id!=='';
$data=['id_dokter'=>'','nama_dokter'=>'','spesialis'=>''];
if($isEdit){$stmt=$pdo->prepare('SELECT id_dokter,nama_dokter,spesialis FROM dokter WHERE id_dokter=:id');$stmt->execute(['id'=>$id]);$found=$stmt->fetch();if(!$found){flash('warning','Data dokter tidak ditemukan.');redirect('dokter');}$data=$found;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $data=['id_dokter'=>strtoupper(trim((string)($_POST['id_dokter']??''))),'nama_dokter'=>trim((string)($_POST['nama_dokter']??'')),'spesialis'=>trim((string)($_POST['spesialis']??''))];
 if(!$isEdit&&!preg_match('/^[A-Z0-9]{3}$/',$data['id_dokter']))$errors[]='ID dokter wajib 3 karakter, contoh D05.';
 if($data['nama_dokter']===''||text_length($data['nama_dokter'])>50)$errors[]='Nama dokter wajib diisi dan maksimal 50 karakter.';
 if($data['spesialis']===''||text_length($data['spesialis'])>30)$errors[]='Spesialisasi wajib diisi dan maksimal 30 karakter.';
 if(!$errors){try{if($isEdit){$stmt=$pdo->prepare('UPDATE dokter SET nama_dokter=:nama,spesialis=:spesialis WHERE id_dokter=:id');$stmt->execute(['nama'=>$data['nama_dokter'],'spesialis'=>$data['spesialis'],'id'=>$id]);flash('success','Data dokter berhasil diperbarui.');}else{$stmt=$pdo->prepare('INSERT INTO dokter (id_dokter,nama_dokter,spesialis) VALUES (:id,:nama,:spesialis)');$stmt->execute(['id'=>$data['id_dokter'],'nama'=>$data['nama_dokter'],'spesialis'=>$data['spesialis']]);flash('success','Dokter baru berhasil ditambahkan.');}redirect('dokter');}catch(Throwable $error){$errors[]=friendly_db_error($error);}}
}
?>
<div class="row justify-content-center"><div class="col-xl-7"><div class="card"><div class="card-header"><?= $isEdit?'Ubah Data Dokter':'Tambah Dokter Baru' ?></div><div class="card-body"><?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label fw-semibold">ID Dokter</label><input name="id_dokter" class="form-control" maxlength="3" value="<?= e($data['id_dokter']) ?>" <?= $isEdit?'readonly':'required' ?> placeholder="D05"><div class="small-help">Format 3 karakter, misalnya D01.</div></div><div class="mb-3"><label class="form-label fw-semibold">Nama Dokter</label><input name="nama_dokter" class="form-control" maxlength="50" required value="<?= e($data['nama_dokter']) ?>"></div><div class="mb-3"><label class="form-label fw-semibold">Spesialisasi</label><input name="spesialis" class="form-control" maxlength="30" required value="<?= e($data['spesialis']) ?>" placeholder="Umum, Anak, Penyakit Dalam"></div><div class="d-flex justify-content-end gap-2 mt-4"><a href="<?= e(app_url('dokter')) ?>" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan Data</button></div></form></div></div></div></div>
