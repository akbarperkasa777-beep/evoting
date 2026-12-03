<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
$maskIdentity = static function (?string $value, int $visible): string {
    if (!$value) return 'Belum terdaftar';
    return substr($value, 0, min($visible, strlen($value))) . str_repeat('*', max(4, strlen($value) - $visible));
};
$statusLabel = (int) $currentVoter['status_memilih'] === 1 ? 'Sudah Memilih' : 'Belum Memilih';
$activePage = 'profil';
$role = 'voter';
$basePath = '../';
$pageTitle = 'Profil Saya';
require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4"><h1 class="page-title">Profil Saya</h1><p class="page-subtitle mb-0">Informasi akun pemilih Anda. Data ini hanya dapat dikelola administrator.</p></div>
<section class="panel" style="max-width:760px">
  <div class="panel-header"><div class="d-flex align-items-center gap-3"><span class="brand-mark"><i class="bi bi-person"></i></span><div><strong>Informasi Pemilih</strong><div class="small muted">Data pribadi ditampilkan secara read-only</div></div></div></div>
  <div class="panel-body"><div class="row g-3">
    <div class="col-md-6"><div class="info-card"><small>Nama Siswa</small><strong><?= e($currentVoter['nama']) ?></strong></div></div>
    <div class="col-md-6"><div class="info-card"><small>Kelas</small><strong><?= e($currentVoter['kelas']) ?></strong></div></div>
    <div class="col-md-6"><div class="info-card"><small>Status Pemilihan</small><strong><?= e($statusLabel) ?></strong></div></div>
    <div class="col-md-6"><div class="info-card"><small>Metode Login</small><strong><?= e($_SESSION['login_method'] ?? 'Token') ?></strong></div></div>
    <div class="col-md-6"><div class="info-card"><small>Kode Token</small><strong><code><?= e($maskIdentity((string) $currentVoter['token'], 3)) ?></code></strong></div></div>
    <div class="col-md-6"><div class="info-card"><small>UID RFID</small><strong><code><?= e($maskIdentity($currentVoter['rfid_uid'], 4)) ?></code></strong></div></div>
  </div></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
