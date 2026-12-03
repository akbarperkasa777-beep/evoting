<?php
declare(strict_types=1);
require_once __DIR__.'/../koneksi.php';require_once __DIR__.'/../config/auth.php';require_admin();
$id=(int)($_GET['id']??0);$stmt=$pdo->prepare('SELECT * FROM candidates WHERE id=:id');$stmt->execute(['id'=>$id]);$row=$stmt->fetch();
if(!$row){set_flash('error','Kandidat tidak ditemukan.');header('Location:kandidat.php');exit;}
$count=$pdo->prepare('SELECT COUNT(*) FROM votes WHERE candidate_id=:id');$count->execute(['id'=>$id]);$hasVotes=(int)$count->fetchColumn()>0;
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify()){set_flash('error','Sesi tidak valid.');}elseif($hasVotes){set_flash('error','Kandidat tidak dapat dihapus karena sudah memiliki suara.');}else{$stmt=$pdo->prepare('DELETE FROM candidates WHERE id=:id');$stmt->execute(['id'=>$id]);if($row['foto']){$path=__DIR__.'/../'.$row['foto'];if(is_file($path))unlink($path);}set_flash('success','Kandidat berhasil dihapus.');}header('Location:kandidat.php');exit;
}
?>
<?php $activePage = 'kandidat'; $role = 'admin'; $basePath = '../'; $pageTitle = 'Hapus Kandidat'; require __DIR__ . '/../includes/header.php'; ?>
<section class="panel mx-auto mt-3" style="max-width:560px"><div class="panel-body text-center p-5"><span class="stat-icon red mx-auto mb-3"><i class="bi bi-trash"></i></span><h1 class="h4">Hapus Kandidat?</h1><p class="muted">Yakin ingin menghapus <strong><?= e($row['nama']) ?></strong>?</p><?php if ($hasVotes): ?><div class="alert alert-warning">Kandidat sudah memiliki suara dan tidak dapat dihapus.</div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="d-flex justify-content-center gap-2"><a class="btn btn-light" href="kandidat.php">Batal</a><button class="btn btn-danger" <?= $hasVotes ? 'disabled' : '' ?>>Ya, Hapus</button></div></form></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
