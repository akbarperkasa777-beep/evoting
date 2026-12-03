<?php
declare(strict_types=1);
require_once __DIR__.'/../koneksi.php';
require_once __DIR__.'/../config/auth.php';
require_admin();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify()){$errors[]='Sesi formulir tidak valid.';}else{
  $nomor=(int)($_POST['nomor_urut']??0);$nama=trim((string)($_POST['nama']??''));$kelas=trim((string)($_POST['kelas']??''));$visi=trim((string)($_POST['visi']??''));$misi=trim((string)($_POST['misi']??''));
  if($nomor<1||$nama===''||$kelas===''||$visi===''||$misi==='')$errors[]='Semua kolom wajib diisi.';
  $stmt=$pdo->prepare('SELECT id FROM candidates WHERE nomor_urut=:n');$stmt->execute(['n'=>$nomor]);if($stmt->fetch())$errors[]='Nomor urut sudah digunakan.';
  $foto=null;
  if(isset($_FILES['foto'])&&$_FILES['foto']['error']!==UPLOAD_ERR_NO_FILE){
   $file=$_FILES['foto'];if($file['error']!==UPLOAD_ERR_OK)$errors[]='Gagal mengunggah foto.';
   elseif($file['size']>2*1024*1024)$errors[]='Ukuran foto maksimal 2 MB.';
   else{$check=getimagesize($file['tmp_name']);$allowed=['image/jpeg','image/png','image/webp'];if(!$check||!in_array($check['mime'],$allowed,true))$errors[]='Foto harus berupa JPG, PNG, atau WebP.';
   if(!$errors){$ext=['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp'][$check['mime']];$dir=__DIR__.'/../uploads/kandidat';if(!is_dir($dir))mkdir($dir,0777,true);$name='kandidat_'.bin2hex(random_bytes(8)).$ext;if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$name))$errors[]='Gagal menyimpan foto.';else $foto='uploads/kandidat/'.$name;}}
  }
  if(!$errors){$stmt=$pdo->prepare('INSERT INTO candidates(nomor_urut,nama,kelas,foto,visi,misi) VALUES(:n,:nama,:kelas,:foto,:visi,:misi)');$stmt->execute(['n'=>$nomor,'nama'=>$nama,'kelas'=>$kelas,'foto'=>$foto,'visi'=>$visi,'misi'=>$misi]);set_flash('success','Kandidat berhasil ditambahkan.');header('Location:kandidat.php');exit;}
 }
}
?>
<?php
$activePage = 'kandidat'; $role = 'admin'; $basePath = '../'; $pageTitle = 'Tambah Kandidat';
require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4"><a href="kandidat.php" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Kandidat</a><h1 class="page-title mt-2">Tambah Kandidat</h1></div>
<section class="panel" style="max-width:900px"><div class="panel-body">
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><div class="row g-3">
  <div class="col-md-3"><label class="form-label">Nomor Urut</label><input type="number" min="1" class="form-control" name="nomor_urut" value="<?= e($_POST['nomor_urut'] ?? '') ?>" required></div>
  <div class="col-md-5"><label class="form-label">Nama Kandidat</label><input class="form-control" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></div>
  <div class="col-md-4"><label class="form-label">Kelas</label><input class="form-control" name="kelas" value="<?= e($_POST['kelas'] ?? '') ?>" required></div>
  <div class="col-12"><label class="form-label">Foto Kandidat</label><input type="file" class="form-control" id="candidatePhoto" name="foto" accept="image/jpeg,image/png,image/webp"><div class="small muted mt-1">JPG, PNG, atau WebP · Maksimal 2 MB · Rasio portrait 3:4 disarankan</div><img id="photoPreview" class="candidate-photo mt-3 d-none" alt="Pratinjau foto kandidat"></div>
  <div class="col-md-6"><label class="form-label">Visi</label><textarea class="form-control" name="visi" rows="5" required><?= e($_POST['visi'] ?? '') ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Misi</label><textarea class="form-control" name="misi" rows="5" required><?= e($_POST['misi'] ?? '') ?></textarea></div>
  <div class="col-12 d-flex flex-wrap justify-content-end gap-2"><a class="btn btn-light" href="kandidat.php">Batal</a><button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Simpan Kandidat</button></div>
</div></form></div></section>
<?php $extraScripts = '<script>document.getElementById("candidatePhoto").addEventListener("change",function(){const file=this.files&&this.files[0];const preview=document.getElementById("photoPreview");if(!file){preview.classList.add("d-none");preview.removeAttribute("src");return}preview.src=URL.createObjectURL(file);preview.classList.remove("d-none")})</script>'; require __DIR__ . '/../includes/footer.php'; ?>
