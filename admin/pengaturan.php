<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        set_flash('error', 'Sesi tidak valid. Silakan coba kembali.');
    } else {
        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, ['dibuka', 'ditutup'], true)) {
            set_flash('error', 'Status pemilihan tidak valid.');
        } else {
            $query = $pdo->prepare('UPDATE settings SET status_pemilihan = :status WHERE id = (SELECT id FROM (SELECT id FROM settings ORDER BY id LIMIT 1) AS active_setting)');
            $query->execute(['status' => $status]);
            set_flash('success', 'Status pemilihan berhasil diperbarui.');
        }
    }
    header('Location: pengaturan.php');
    exit;
}
$status = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn() ?: 'ditutup';
$candidateCount = (int) $pdo->query('SELECT COUNT(*) FROM candidates')->fetchColumn();
$voterCount = (int) $pdo->query('SELECT COUNT(*) FROM voters')->fetchColumn();
$flash = get_flash();
$activePage = 'pengaturan'; $role = 'admin'; $basePath = '../'; $pageTitle = 'Pengaturan Pemilihan';
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4"><h1 class="page-title">Pengaturan Pemilihan</h1><p class="page-subtitle mb-0">Atur periode penerimaan suara dan periksa kesiapan sistem.</p></div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-clock me-1"></i>Waktu Server</small><strong id="serverTime" style="font-variant-numeric: tabular-nums;"><?= e(date('d M Y · H:i:s')) ?> WIB</strong></div></div>
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-person-badge me-1"></i>Kandidat Terdaftar</small><strong><?= $candidateCount ?> kandidat</strong></div></div>
  <div class="col-12 col-md-4"><div class="info-card"><small><i class="bi bi-people me-1"></i>Pemilih Terdaftar</small><strong><?= $voterCount ?> pemilih</strong></div></div>
</div>
<section class="panel" style="max-width:820px">
  <div class="panel-header"><strong>Status Pemilihan Saat Ini</strong><span class="badge rounded-pill <?= $status === 'dibuka' ? 'text-bg-success' : 'text-bg-secondary' ?>">Pemilihan <?= e($status) ?></span></div>
  <div class="panel-body"><div class="d-flex align-items-center gap-3 mb-4"><span class="stat-icon <?= $status === 'dibuka' ? 'green' : 'red' ?>"><i class="bi <?= $status === 'dibuka' ? 'bi-unlock-fill' : 'bi-lock-fill' ?>"></i></span><div><h2 class="h5 mb-1"><?= $status === 'dibuka' ? 'Penerimaan suara sedang dibuka' : 'Penerimaan suara sedang ditutup' ?></h2><p class="muted mb-0">Perubahan status langsung memengaruhi akses siswa ke bilik suara.</p></div></div>
    <div class="row g-3"><div class="col-md-6"><form method="post" class="status-form" data-action="dibuka"><?= csrf_field() ?><input type="hidden" name="status" value="dibuka"><button class="btn btn-success w-100 p-3" <?= $status === 'dibuka' ? 'disabled' : '' ?>><i class="bi bi-unlock me-1"></i>Buka Pemilihan</button></form></div><div class="col-md-6"><form method="post" class="status-form" data-action="ditutup"><?= csrf_field() ?><input type="hidden" name="status" value="ditutup"><button class="btn btn-outline-danger w-100 p-3" <?= $status === 'ditutup' ? 'disabled' : '' ?>><i class="bi bi-lock me-1"></i>Tutup Pemilihan</button></form></div></div>
  </div>
</section>
<?php $extraScripts='<script>(function(){const el=document.getElementById("serverTime");if(!el)return;const serverStartMs='.(time()*1000).';const clientStartMs=Date.now();const months=["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];const pad=function(n){return String(n).padStart(2,"0")};function render(){const wib=new Date(serverStartMs+(Date.now()-clientStartMs)+7*3600*1000);el.textContent=pad(wib.getUTCDate())+" "+months[wib.getUTCMonth()]+" "+wib.getUTCFullYear()+" · "+pad(wib.getUTCHours())+":"+pad(wib.getUTCMinutes())+":"+pad(wib.getUTCSeconds())+" WIB"}render();setInterval(render,1000)})();document.querySelectorAll(".status-form").forEach(function(form){form.addEventListener("submit",function(event){event.preventDefault();const opening=form.dataset.action==="dibuka";Swal.fire({title:opening?"Buka pemilihan?":"Tutup pemilihan?",text:opening?"Siswa dapat mulai memberikan suara.":"Siswa tidak dapat lagi memberikan suara.",icon:"warning",showCancelButton:true,confirmButtonText:opening?"Ya, buka":"Ya, tutup",cancelButtonText:"Batal",confirmButtonColor:opening?"#16A36A":"#DC3545"}).then(function(result){if(result.isConfirmed)form.submit()})})})</script>';require __DIR__ . '/../includes/footer.php'; ?>
