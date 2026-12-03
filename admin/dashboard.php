<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$total = (int) $pdo->query('SELECT COUNT(*) FROM voters')->fetchColumn();
$voted = (int) $pdo->query('SELECT COUNT(*) FROM voters WHERE status_memilih = 1')->fetchColumn();
$notVoted = max(0, $total - $voted);
$votes = (int) $pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
$percent = $total > 0 ? round(($voted / $total) * 100, 1) : 0;
$setting = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn() ?: 'ditutup';
$candidates = $pdo->query('SELECT id, nomor_urut, nama, kelas, foto FROM candidates ORDER BY nomor_urut LIMIT 5')->fetchAll();
$activePage = 'dashboard';
$role = 'admin';
$basePath = '../';
$pageTitle = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div><h1 class="page-title">Ringkasan Pemilihan</h1><p class="page-subtitle mb-0">Pantau partisipasi pemilih dan kesiapan pemilihan ketua organisasi SMK PGRI 2 Ponorogo.</p></div>
  <span class="badge rounded-pill <?= $setting === 'dibuka' ? 'text-bg-success' : 'text-bg-secondary' ?>"><i class="bi bi-circle-fill me-1"></i>Pemilihan <?= e($setting) ?></span>
</div>
<div class="row g-3 mb-4">
  <?php foreach ([['Total Pemilih', $total, 'people', 'blue', 'Terdaftar'], ['Sudah Memilih', $voted, 'person-check', 'green', $percent . '% partisipasi'], ['Belum Memilih', $notVoted, 'hourglass-split', 'orange', 'Masih memiliki hak pilih'], ['Total Suara Masuk', $votes, 'ballot-check', 'red', 'Suara tersimpan']] as [$label, $value, $icon, $color, $caption]): ?>
    <div class="col-12 col-sm-6 col-xl-3"><article class="stat-card"><div><small><?= e($label) ?></small><h3><?= number_format((int) $value) ?></h3><span class="small muted"><?= e((string) $caption) ?></span></div><span class="stat-icon <?= e($color) ?>"><i class="bi bi-<?= e($icon) ?>"></i></span></article></div>
  <?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-12 col-lg-7">
    <section class="panel h-100">
      <div class="panel-header"><div><strong>Grafik Partisipasi Pemilih</strong><div class="small muted">Perbandingan pemilih yang sudah dan belum memilih</div></div></div>
      <div class="panel-body">
        <?php if ($votes === 0): ?><div class="empty-box"><i class="bi bi-bar-chart-line fs-2 d-block mb-2"></i>Grafik akan tampil setelah suara pertama masuk.</div>
        <?php else: ?><div class="chart-wrap"><canvas id="participationChart" aria-label="Grafik partisipasi pemilih"></canvas></div><?php endif; ?>
      </div>
    </section>
  </div>
  <div class="col-lg-5">
    <section class="panel mb-3">
      <div class="panel-header"><strong>Status Pemilihan Saat Ini</strong><a class="btn btn-sm btn-outline-primary" href="pengaturan.php">Pengaturan</a></div>
      <div class="panel-body d-flex align-items-center gap-3">
        <span class="stat-icon <?= $setting === 'dibuka' ? 'green' : 'red' ?>"><i class="bi <?= $setting === 'dibuka' ? 'bi-unlock-fill' : 'bi-lock-fill' ?>"></i></span>
        <div><span class="badge <?= $setting === 'dibuka' ? 'text-bg-success' : 'text-bg-secondary' ?>">Pemilihan <?= e($setting) ?></span><p class="muted small mb-0 mt-2">Partisipasi saat ini <?= $percent ?>% (<?= $voted ?> dari <?= $total ?> pemilih).</p></div>
      </div>
    </section>
    <section class="panel">
      <div class="panel-header"><strong>Ringkasan Daftar Kandidat</strong><a href="kandidat.php" class="small text-decoration-none">Kelola <i class="bi bi-arrow-right"></i></a></div>
      <?php if (!$candidates): ?><div class="empty-box">Belum ada kandidat terdaftar.</div><?php else: ?>
        <div class="list-group list-group-flush"><?php foreach ($candidates as $candidate): ?>
          <div class="list-group-item d-flex align-items-center gap-3 py-3"><img src="<?= $candidate['foto'] ? '../' . e($candidate['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" class="candidate-thumb" alt=""><div><span class="badge text-bg-light me-1">No. <?= (int) $candidate['nomor_urut'] ?></span><strong><?= e($candidate['nama']) ?></strong><div class="small muted"><?= e($candidate['kelas']) ?></div></div></div>
        <?php endforeach; ?></div>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php
$extraScripts = $votes > 0
    ? '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script><script>new Chart(document.getElementById("participationChart"),{type:"doughnut",data:{labels:["Sudah memilih","Belum memilih"],datasets:[{data:[' . $voted . ',' . $notVoted . '],backgroundColor:["#16A36A","#E2E8F0"],borderWidth:0}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:"bottom"}}}})</script>'
    : '';
require __DIR__ . '/../includes/footer.php';
