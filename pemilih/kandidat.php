<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';

$hasVoted = (int) $currentVoter['status_memilih'] === 1;
$candidates = $pdo->query('SELECT id, nomor_urut, nama, kelas, foto, visi, misi FROM candidates ORDER BY nomor_urut')->fetchAll();
$activePage = 'kandidat';
$role = 'voter';
$basePath = '../';
$pageTitle = 'Pilih Kandidat';
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div><h1 class="page-title">Bilik Suara</h1><p class="page-subtitle mb-0">Pertimbangkan visi dan misi sebelum menentukan pilihan.</p></div>
  <span class="badge rounded-pill <?= $electionStatus === 'dibuka' ? 'text-bg-success' : 'text-bg-secondary' ?>">Pemilihan <?= e($electionStatus) ?></span>
</div>
<?php if ($electionStatus !== 'dibuka'): ?>
  <div class="voting-closed"><div><span class="stat-icon red mx-auto mb-3"><i class="bi bi-lock-fill"></i></span><h2 class="h4">Pemilihan Ditutup</h2><p class="muted">Bilik suara tidak menerima pilihan saat ini.</p><a class="btn btn-outline-primary" href="dashboard.php">Kembali ke Dashboard</a></div></div>
<?php elseif ($hasVoted): ?>
  <div class="voting-closed"><div><span class="stat-icon green mx-auto mb-3"><i class="bi bi-check-circle-fill"></i></span><h2 class="h4">Hak pilih telah digunakan</h2><p class="muted">Suara Anda tersimpan dengan aman dan tidak dapat diubah.</p><a class="btn btn-outline-primary" href="dashboard.php">Lihat Dashboard</a></div></div>
<?php elseif (!$candidates): ?>
  <div class="panel empty-box">Kandidat belum tersedia. Silakan kembali lagi nanti.</div>
<?php else: ?>
  <div class="candidate-grid">
    <?php foreach ($candidates as $candidate): ?>
      <article class="candidate-card">
        <img src="<?= $candidate['foto'] ? '../' . e($candidate['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" alt="Foto <?= e($candidate['nama']) ?>">
        <div class="candidate-card-body">
          <div class="d-flex align-items-center gap-3 mb-3"><span class="candidate-number"><?= (int) $candidate['nomor_urut'] ?></span><div><strong><?= e($candidate['nama']) ?></strong><div class="small muted"><?= e($candidate['kelas']) ?></div></div></div>
          <h2 class="h6">Visi</h2><p><?= nl2br(e($candidate['visi'])) ?></p>
          <h2 class="h6">Misi</h2><p><?= nl2br(e($candidate['misi'])) ?></p>
          <form method="post" action="simpan_suara.php" class="vote-form mt-4">
            <?= csrf_field() ?><input type="hidden" name="candidate_id" value="<?= (int) $candidate['id'] ?>">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check2-circle me-1"></i>Pilih Kandidat Ini</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php
$extraScripts = '<script>document.querySelectorAll(".vote-form").forEach(function(form){form.addEventListener("submit",function(event){event.preventDefault();Swal.fire({title:"Simpan pilihan ini?",text:"Suara yang sudah disimpan tidak dapat diubah.",icon:"question",showCancelButton:true,confirmButtonText:"Ya, simpan suara",cancelButtonText:"Periksa lagi",confirmButtonColor:"#1976D2"}).then(function(result){if(result.isConfirmed)HTMLFormElement.prototype.submit.call(form)})})})</script>';
require __DIR__ . '/../includes/footer.php';
