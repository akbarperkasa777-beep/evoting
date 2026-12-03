<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';

$candidates = $pdo->query('SELECT id, nomor_urut, nama, kelas, foto, visi, misi FROM candidates ORDER BY nomor_urut')->fetchAll();
$flash = get_flash();
$hasVoted = (int) $currentVoter['status_memilih'] === 1;
$activePage = 'dashboard';
$role = 'voter';
$basePath = '../';
$pageTitle = 'Dashboard Pemilih';
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
require __DIR__ . '/../includes/header.php';
?>
<section class="welcome-banner mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><span class="badge text-bg-light text-primary mb-2">PORTAL PEMILIH · SMK PGRI 2 PONOROGO</span><h1 class="mb-2">Selamat Datang, <?= e($currentVoter['nama']) ?>!</h1><p class="mb-0 opacity-75">Gunakan hak suara Anda secara bijak untuk menentukan pemimpin organisasi SMK PGRI 2 Ponorogo.</p></div>
    <i class="bi bi-ballot-check display-4 opacity-75"></i>
  </div>
</section>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-person me-1"></i>Nama Siswa</small><strong><?= e($currentVoter['nama']) ?></strong></div></div>
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-mortarboard me-1"></i>Kelas</small><strong><?= e($currentVoter['kelas']) ?></strong></div></div>
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-check2-circle me-1"></i>Status Hak Pilih</small><strong><?= $hasVoted ? 'Sudah Memilih' : 'Belum Memilih' ?></strong></div></div>
</div>
<section class="status-banner mb-4">
  <?php if ($electionStatus === 'ditutup'): ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3"><div><span class="badge text-bg-secondary mb-2">Pemilihan Ditutup</span><h2 class="h5 mb-1">Periode pemilihan telah berakhir</h2><p class="muted mb-0"><?= $hasVoted ? 'Terima kasih, suara Anda telah tersimpan.' : 'Saat ini Anda tidak dapat memberikan suara.' ?></p></div><button class="btn btn-secondary" disabled><i class="bi bi-lock me-1"></i>Pemilihan Berakhir</button></div>
  <?php elseif ($hasVoted): ?>
    <div class="d-flex align-items-center gap-3"><span class="stat-icon green"><i class="bi bi-check-circle-fill"></i></span><div><span class="badge text-bg-success mb-2">Sudah Memilih</span><h2 class="h5 mb-1">Suara Anda tersimpan dengan aman</h2><p class="muted mb-0">Terima kasih telah berpartisipasi. Hak pilih hanya dapat digunakan satu kali.</p></div></div>
  <?php else: ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3"><div><span class="badge text-bg-warning mb-2">Belum Memilih</span><h2 class="h5 mb-1">Hak pilih Anda menanti</h2><p class="muted mb-0">Kenali para kandidat, lalu tentukan pilihan Anda.</p></div><a class="btn btn-primary px-4" href="kandidat.php"><i class="bi bi-arrow-right-circle me-1"></i>Mulai Memilih</a></div>
  <?php endif; ?>
</section>
<div class="d-flex justify-content-between align-items-end gap-3 mb-3"><div><h2 class="page-title fs-5">Kenali Kandidat</h2><p class="page-subtitle mb-0">Pelajari gagasan setiap calon sebelum memilih.</p></div></div>
<?php if (!$candidates): ?><div class="panel empty-box">Belum ada kandidat yang terdaftar.</div><?php else: ?>
<div class="candidate-grid">
  <?php foreach ($candidates as $candidate): ?>
    <article class="candidate-card">
      <img src="<?= $candidate['foto'] ? '../' . e($candidate['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" alt="Foto <?= e($candidate['nama']) ?>">
      <div class="candidate-card-body">
        <div class="d-flex align-items-center gap-3 mb-3"><span class="candidate-number"><?= (int) $candidate['nomor_urut'] ?></span><div><strong><?= e($candidate['nama']) ?></strong><div class="small muted"><?= e($candidate['kelas']) ?></div></div></div>
        <p class="small muted mb-3"><?= e(mb_strimwidth((string) $candidate['visi'], 0, 100, '...')) ?></p>
        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#candidate<?= (int) $candidate['id'] ?>">Lihat Detail</button>
      </div>
    </article>
    <div class="modal fade" id="candidate<?= (int) $candidate['id'] ?>" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content border-0 rounded-4"><div class="modal-header"><h2 class="modal-title fs-5">No. <?= (int) $candidate['nomor_urut'] ?> · <?= e($candidate['nama']) ?></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body p-4"><div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 mb-3 pb-3 border-bottom"><img class="modal-candidate-photo flex-shrink-0" src="<?= $candidate['foto'] ? '../' . e($candidate['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" alt="Foto <?= e($candidate['nama']) ?>"><div class="text-center text-sm-start"><div class="small muted">Kelas</div><strong><?= e($candidate['kelas']) ?></strong></div></div><h3 class="h6">Visi</h3><p><?= nl2br(e($candidate['visi'])) ?></p><h3 class="h6">Misi</h3><p class="mb-0"><?= nl2br(e($candidate['misi'])) ?></p></div></div></div></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($flash): $extraScripts = '<script>Swal.fire({icon:' . json_encode($flash['type'] === 'success' ? 'success' : 'info') . ',title:' . json_encode($flash['type'] === 'success' ? 'Suara tersimpan' : 'Informasi') . ',text:' . json_encode($flash['message']) . ',confirmButtonColor:"#1976D2"})</script>'; endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
