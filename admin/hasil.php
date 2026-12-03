<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();
$status = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn() ?: 'ditutup';
$rows = [];
$winner = null;
$totalVotes = 0;
$voterCount = (int) $pdo->query('SELECT COUNT(*) FROM voters')->fetchColumn();
$votedCount = (int) $pdo->query('SELECT COUNT(*) FROM voters WHERE status_memilih = 1')->fetchColumn();
$participation = $voterCount > 0 ? round($votedCount * 100 / $voterCount, 1) : 0;
if ($status === 'ditutup') {
    $rows = $pdo->query('SELECT c.id, c.nomor_urut, c.nama, c.foto, c.kelas, COUNT(v.id) AS suara FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.id GROUP BY c.id, c.nomor_urut, c.nama, c.foto, c.kelas ORDER BY c.nomor_urut')->fetchAll();
    $totalVotes = (int) $pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
    foreach ($rows as $candidate) {
        if ($winner === null || (int) $candidate['suara'] > (int) $winner['suara']) $winner = $candidate;
    }
    if ($totalVotes === 0) $winner = null;
}
$activePage='hasil';$role='admin';$basePath='../';$pageTitle='Hasil / Quick Count';
$extraHead = $status === 'ditutup' ? '<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">' : '';
require __DIR__ . '/../includes/header.php';
?>
<div class="mb-4"><h1 class="page-title">Hasil Pemilihan</h1><p class="page-subtitle mb-0">Hasil resmi hanya tersedia setelah pemilihan ditutup.</p></div>
<?php if ($status === 'dibuka'): ?>
  <div class="voting-closed"><div><span class="stat-icon blue mx-auto mb-3"><i class="bi bi-lock-fill"></i></span><h2 class="h4">Hasil masih dikunci</h2><p class="muted">Hasil suara akan ditampilkan setelah administrator menutup pemilihan.</p><a class="btn btn-outline-primary" href="pengaturan.php">Buka Pengaturan</a></div></div>
<?php else: ?>
  <?php if ($winner): ?><section class="welcome-banner mb-3"><div class="d-flex align-items-center gap-3"><span class="stat-icon bg-white text-warning"><i class="bi bi-trophy-fill"></i></span><div><small class="opacity-75">KANDIDAT PERAIH SUARA TERBANYAK</small><h2 class="h4 mb-0"><?= e($winner['nama']) ?></h2><span class="small opacity-75">Nomor urut <?= (int) $winner['nomor_urut'] ?> · <?= (int) $winner['suara'] ?> suara</span></div></div></section><?php else: ?><div class="alert alert-info">Pemilihan telah ditutup tanpa suara yang masuk.</div><?php endif; ?>
  <div class="row g-3 mb-3">
    <div class="col-12 col-md-6"><article class="stat-card"><div><small>Total Suara Masuk</small><h3><?= $totalVotes ?></h3><span class="small muted">Dari seluruh suara yang tercatat</span></div><span class="stat-icon blue"><i class="bi bi-envelope-check"></i></span></article></div>
    <div class="col-12 col-md-6"><article class="stat-card"><div><small>Partisipasi Pemilih</small><h3><?= $participation ?>%</h3><span class="small muted"><?= $votedCount ?> dari <?= $voterCount ?> pemilih</span></div><span class="stat-icon green"><i class="bi bi-people"></i></span></article></div>
  </div>
  <div class="row g-3">
    <div class="col-12 col-lg-7"><section class="panel h-100"><div class="panel-header"><strong>Grafik Perolehan Suara</strong></div><div class="panel-body"><?php if (!$rows): ?><div class="empty-box">Belum ada data kandidat untuk ditampilkan.</div><?php else: ?><div class="chart-wrap chart-wrap-lg"><canvas id="resultChart"></canvas></div><?php endif; ?></div></section></div>
    <div class="col-12 col-lg-5"><section class="panel h-100"><div class="panel-header"><strong>Perolehan Suara Kandidat</strong></div><div class="table-responsive p-3"><table class="table" id="resultTable"><thead><tr><th>Kandidat</th><th>Suara</th><th>Persentase</th></tr></thead><tbody><?php foreach ($rows as $row): $percent = $totalVotes > 0 ? round((int) $row['suara'] * 100 / $totalVotes, 1) : 0; ?><tr><td><div class="d-flex align-items-center gap-2"><img class="candidate-thumb" src="<?= $row['foto'] ? '../' . e($row['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" alt=""><div><strong><?= e($row['nama']) ?></strong><div class="small muted">No. <?= (int) $row['nomor_urut'] ?></div></div></div></td><td><?= (int) $row['suara'] ?></td><td><?= $percent ?>%</td></tr><?php endforeach; ?></tbody></table></div></section></div>
  </div>
<?php endif; ?>
<?php
$extraScripts = '';
if ($status === 'ditutup' && $rows) {
    $labels = array_map(static fn(array $row): string => 'No. ' . $row['nomor_urut'] . ' · ' . $row['nama'], $rows);
    $values = array_map(static fn(array $row): int => (int) $row['suara'], $rows);
    $extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script><script>new Chart(document.getElementById("resultChart"),{type:"bar",data:{labels:' . json_encode($labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ',datasets:[{label:"Jumlah suara",data:' . json_encode($values) . ',backgroundColor:"#1976D2",borderRadius:7}]},options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,ticks:{precision:0}}},plugins:{legend:{display:false}}}});</script><script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script><script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script><script>new DataTable("#resultTable",{pageLength:10,language:{search:"Cari:",zeroRecords:"Data tidak ditemukan",paginate:{previous:"Sebelumnya",next:"Berikutnya"}}})</script>';
}
require __DIR__ . '/../includes/footer.php';
