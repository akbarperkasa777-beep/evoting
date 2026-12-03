<?php
declare(strict_types=1);
require_once __DIR__.'/../koneksi.php';require_once __DIR__.'/../config/auth.php';require_admin();
$id=(int)($_GET['id']??0);$stmt=$pdo->prepare('SELECT * FROM candidates WHERE id=:id');$stmt->execute(['id'=>$id]);$row=$stmt->fetch();if(!$row){set_flash('error','Kandidat tidak ditemukan.');header('Location:kandidat.php');exit;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify())$errors[]='Sesi formulir tidak valid.';
 else{$nomor=(int)($_POST['nomor_urut']??0);$nama=trim((string)($_POST['nama']??''));$kelas=trim((string)($_POST['kelas']??''));$visi=trim((string)($_POST['visi']??''));$misi=trim((string)($_POST['misi']??''));if($nomor<1||$nama===''||$kelas===''||$visi===''||$misi==='')$errors[]='Semua kolom wajib diisi.';
 $stmt=$pdo->prepare('SELECT id FROM candidates WHERE nomor_urut=:n AND id<>:id');$stmt->execute(['n'=>$nomor,'id'=>$id]);if($stmt->fetch())$errors[]='Nomor urut sudah digunakan.';
 $foto=$row['foto'];if(isset($_FILES['foto'])&&$_FILES['foto']['error']!==UPLOAD_ERR_NO_FILE){$file=$_FILES['foto'];if($file['error']!==UPLOAD_ERR_OK)$errors[]='Gagal mengunggah foto.';elseif($file['size']>2*1024*1024)$errors[]='Ukuran foto maksimal 2 MB.';else{$check=getimagesize($file['tmp_name']);$allowed=['image/jpeg','image/png','image/webp'];if(!$check||!in_array($check['mime'],$allowed,true))$errors[]='Foto tidak valid.';else{$ext=['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp'][$check['mime']];$dir=__DIR__.'/../uploads/kandidat';if(!is_dir($dir)&&!mkdir($dir,0775,true)&&!is_dir($dir))$errors[]='Folder unggahan foto tidak dapat dibuat.';$name='kandidat_'.bin2hex(random_bytes(8)).$ext;if(!$errors&&!move_uploaded_file($file['tmp_name'],$dir.'/'.$name))$errors[]='Gagal menyimpan foto.';elseif(!$errors)$foto='uploads/kandidat/'.$name;}}}
 if(!$errors){$stmt=$pdo->prepare('UPDATE candidates SET nomor_urut=:n,nama=:nama,kelas=:kelas,foto=:foto,visi=:visi,misi=:misi WHERE id=:id');$stmt->execute(['n'=>$nomor,'nama'=>$nama,'kelas'=>$kelas,'foto'=>$foto,'visi'=>$visi,'misi'=>$misi,'id'=>$id]);if($foto!==$row['foto']&&$row['foto']){$old=__DIR__.'/../'.$row['foto'];if(is_file($old))unlink($old);}set_flash('success','Data kandidat berhasil diperbarui.');header('Location:kandidat.php');exit;}
 }}
?>
<?php $activePage = 'kandidat'; $role = 'admin'; $basePath = '../'; $pageTitle = 'Edit Kandidat'; require __DIR__ . '/../includes/header.php'; ?>
<div class="mb-4"><a href="kandidat.php" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Kandidat</a><h1 class="page-title mt-2">Edit Kandidat</h1></div>
<section class="panel" style="max-width:900px"><div class="panel-body">
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><div class="row g-3">
  <div class="col-md-3"><label class="form-label">Nomor Urut</label><input type="number" min="1" class="form-control" name="nomor_urut" value="<?= e((string) $row['nomor_urut']) ?>" required></div>
  <div class="col-md-5"><label class="form-label">Nama Kandidat</label><input class="form-control" name="nama" value="<?= e($row['nama']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Kelas</label><input class="form-control" name="kelas" value="<?= e($row['kelas']) ?>" required></div>
  <div class="col-12"><label class="form-label">Foto Kandidat</label><div><img src="<?= $row['foto'] ? '../' . e($row['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" id="photoPreview" class="candidate-photo mb-3" alt="Foto kandidat saat ini"></div><input type="file" class="form-control" id="candidatePhoto" name="foto" accept="image/jpeg,image/png,image/webp"><div class="small muted mt-1">JPG, PNG, atau WebP · Maksimal 2 MB</div></div>
  <div class="col-md-6"><label class="form-label">Visi</label><textarea class="form-control" name="visi" rows="5" required><?= e($row['visi']) ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Misi</label><textarea class="form-control" name="misi" rows="5" required><?= e($row['misi']) ?></textarea></div>
  <div class="col-12 d-flex flex-wrap justify-content-end gap-2"><a class="btn btn-light" href="kandidat.php">Batal</a><button class="btn btn-primary">Perbarui Kandidat</button></div>
</div></form></div></section>
<?php $extraScripts = '<script>document.getElementById("candidatePhoto").addEventListener("change",function(){const file=this.files&&this.files[0];if(file)document.getElementById("photoPreview").src=URL.createObjectURL(file)})</script>'; require __DIR__ . '/../includes/footer.php'; ?>
