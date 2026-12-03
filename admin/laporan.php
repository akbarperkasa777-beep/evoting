<?php
declare(strict_types=1);
require_once __DIR__ . '/laporan_data.php';
$report = load_laporan_data($pdo);
$activePage = 'laporan';
$role = 'admin';
$basePath = '../';
$pageTitle = 'Laporan Pemilihan';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4 report-actions">
  <div><h1 class="page-title">Laporan Pemilihan</h1><p class="page-subtitle mb-0">Rekapitulasi resmi E-Voting SMK PGRI 2 Ponorogo · Dicetak <?= e(laporan_tanggal($report['dicetak_pada'])) ?></p></div>
  <div class="d-flex flex-wrap gap-2">
    <a class="btn btn-outline-primary" href="export_laporan_pdf.php?print=1" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak / Download PDF</a>
    <a class="btn btn-success" href="export_laporan_excel.php"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3"><article class="stat-card"><div><small>Status Pemilihan</small><h3 class="fs-4"><span class="badge <?= $report['status'] === 'dibuka' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(strtoupper((string) $report['status'])) ?></span></h3><span class="small muted">Status saat laporan dibuat</span></div><span class="stat-icon blue"><i class="bi bi-toggle-on"></i></span></article></div>
  <div class="col-12 col-sm-6 col-xl-3"><article class="stat-card"><div><small>Total Pemilih</small><h3><?= (int) $report['total_pemilih'] ?></h3><span class="small muted">Terdaftar dalam sistem</span></div><span class="stat-icon blue"><i class="bi bi-people"></i></span></article></div>
  <div class="col-12 col-sm-6 col-xl-3"><article class="stat-card"><div><small>Suara Masuk</small><h3><?= (int) $report['total_suara'] ?></h3><span class="small muted"><?= (int) $report['sudah_memilih'] ?> pemilih tercatat sudah memilih</span></div><span class="stat-icon green"><i class="bi bi-check2-square"></i></span></article></div>
  <div class="col-12 col-sm-6 col-xl-3"><article class="stat-card"><div><small>Belum Memilih · Partisipasi</small><h3><?= (int) $report['belum_memilih'] ?> <span class="fs-5 muted">/ <?= e((string) $report['partisipasi']) ?>%</span></h3><span class="small muted">Dari total pemilih terdaftar</span></div><span class="stat-icon orange"><i class="bi bi-pie-chart"></i></span></article></div>
</div>

<section class="panel mb-4">
  <div class="panel-header"><div><strong>Rekapitulasi Perolehan Suara</strong><div class="small muted">Persentase dihitung dari seluruh suara yang tercatat.</div></div></div>
  <div class="table-responsive p-3"><table class="table table-hover align-middle"><thead><tr><th>No. Urut</th><th>Nama Kandidat</th><th>Kelas</th><th>Jumlah Suara</th><th>Persentase</th></tr></thead><tbody>
    <?php if (!$report['kandidat']): ?><tr><td colspan="5" class="text-center muted py-4">Belum ada kandidat.</td></tr><?php endif; ?>
    <?php foreach ($report['kandidat'] as $candidate): ?><tr><td><?= (int) $candidate['nomor_urut'] ?></td><td><strong><?= e((string) $candidate['nama']) ?></strong></td><td><?= e((string) $candidate['kelas']) ?></td><td><?= (int) $candidate['suara'] ?></td><td><?= e((string) $candidate['persentase']) ?>%</td></tr><?php endforeach; ?>
  </tbody><tfoot><tr><th colspan="3">Total Suara Masuk</th><th><?= (int) $report['total_suara'] ?></th><th><?= $report['total_suara'] > 0 ? '100%' : '0%' ?></th></tr></tfoot></table></div>
</section>

<section class="panel">
  <div class="panel-header"><div><strong>Partisipasi Pemilih</strong><div class="small muted">Daftar ini hanya memuat status dan waktu partisipasi, tidak menampilkan pilihan kandidat.</div></div></div>
  <div class="table-responsive p-3"><table class="table table-hover align-middle"><thead><tr><th>Nama Pemilih</th><th>Kelas</th><th>Status</th><th>Waktu Memilih</th></tr></thead><tbody>
    <?php if (!$report['pemilih']): ?><tr><td colspan="4" class="text-center muted py-4">Belum ada data pemilih.</td></tr><?php endif; ?>
    <?php foreach ($report['pemilih'] as $participant): ?><tr><td><?= e((string) $participant['nama']) ?></td><td><?= e((string) $participant['kelas']) ?></td><td><span class="badge <?= (int) $participant['status_memilih'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int) $participant['status_memilih'] === 1 ? 'Sudah Memilih' : 'Belum Memilih' ?></span></td><td><?= $participant['waktu_memilih'] ? e(laporan_tanggal(new DateTimeImmutable((string) $participant['waktu_memilih'], new DateTimeZone('Asia/Jakarta')))) : '—' ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
