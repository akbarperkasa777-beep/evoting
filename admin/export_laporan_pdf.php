<?php
declare(strict_types=1);
require_once __DIR__ . '/laporan_data.php';
$report = load_laporan_data($pdo);
$logoPath = is_file(__DIR__ . '/../assets/img/logo-smk-pgri2.jpg')
    ? '../assets/img/logo-smk-pgri2.jpg'
    : (is_file(__DIR__ . '/../assets/img/logo-smk.jpg') ? '../assets/img/logo-smk.jpg' : '');
?>
<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan E-Voting SMK PGRI 2 Ponorogo - <?= e(laporan_tanggal_file($report['dicetak_pada'])) ?></title>
  <?php if ($logoPath !== ''): ?><link rel="icon" type="image/jpeg" href="<?= e($logoPath) ?>"><?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box}body{margin:0;padding:28px;color:#172b43;font:12px/1.5 "Plus Jakarta Sans",Arial,sans-serif}main{max-width:1000px;margin:auto}.actions{display:flex;justify-content:flex-end;gap:8px;margin:0 auto 16px;max-width:1000px}.actions button{padding:10px 16px;border:0;border-radius:6px;color:#fff;background:#1769aa;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer}.actions .close{color:#24364b;background:#e8edf3}.school-head{display:flex;align-items:center;gap:18px;padding-bottom:18px;border-bottom:3px double #1769aa}.school-head img{width:76px;height:76px;object-fit:contain}.school-head h1{margin:0;font-size:20px}.school-head p{margin:3px 0 0;color:#52647a}.title{text-align:center;margin:22px 0}.title h2{margin:0 0 4px;font-size:18px}.title p{margin:0;color:#52647a}.summary{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:18px}.summary div{padding:11px;border:1px solid #d6dee8;border-radius:6px}.summary strong{display:block;font-size:16px}.summary span{color:#52647a}.status{font-weight:700}.status-open{color:#087443}.status-closed{color:#a72a39}h3{font-size:14px;margin:20px 0 8px}table{width:100%;border-collapse:collapse;margin-bottom:18px}th,td{padding:7px 9px;text-align:left;vertical-align:top;border:1px solid #ccd6e2}th{background:#edf3f8}tfoot th{background:#f5f7fa}.signatures{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin:42px 0 0;text-align:center}.signatures p{margin:0 0 76px}.signatures strong{display:block;text-decoration:underline}.footnote{text-align:right;color:#52647a;font-size:10px;margin-top:14px}@media(max-width:600px){body{padding:14px}.summary{grid-template-columns:repeat(2,1fr)}.school-head img{width:56px;height:56px}.school-head h1{font-size:16px}table{font-size:10px}th,td{padding:5px}}@media print{@page{size:A4 portrait;margin:14mm}body{padding:0;font-size:10px}.actions{display:none!important}.school-head img{width:65px;height:65px}.summary{grid-template-columns:repeat(4,1fr)}tr{break-inside:avoid}h3{break-after:avoid}.signatures{break-inside:avoid}}
  </style>
</head>
<body>
<div class="actions"><button type="button" onclick="window.print()"><i>▣</i> Cetak / Simpan PDF</button><button class="close" type="button" onclick="window.close()">Tutup</button></div>
<main>
  <header class="school-head">
    <?php if ($logoPath !== ''): ?><img src="<?= e($logoPath) ?>" alt="Logo SMK PGRI 2 Ponorogo"><?php endif; ?>
    <div><h1>SMK PGRI 2 PONOROGO</h1><p>E-Voting Pemilihan Ketua Organisasi</p></div>
  </header>
  <section class="title"><h2>LAPORAN HASIL PEMILIHAN</h2><p>Dicetak pada <?= e(laporan_tanggal($report['dicetak_pada'])) ?></p></section>
  <section class="summary">
    <div><span>Status pemilihan</span><strong class="status <?= $report['status'] === 'dibuka' ? 'status-open' : 'status-closed' ?>"><?= e(strtoupper((string) $report['status'])) ?></strong></div>
    <div><span>Total pemilih</span><strong><?= (int) $report['total_pemilih'] ?></strong></div>
    <div><span>Suara masuk</span><strong><?= (int) $report['total_suara'] ?></strong></div>
    <div><span>Partisipasi</span><strong><?= (int) $report['sudah_memilih'] ?> / <?= (int) $report['total_pemilih'] ?> (<?= e((string) $report['partisipasi']) ?>%)</strong></div>
  </section>
  <h3>Rekapitulasi Perolehan Suara Kandidat</h3>
  <table><thead><tr><th>No. Urut</th><th>Nama Kandidat</th><th>Kelas</th><th>Jumlah Suara</th><th>Persentase</th></tr></thead><tbody>
    <?php foreach ($report['kandidat'] as $candidate): ?><tr><td><?= (int) $candidate['nomor_urut'] ?></td><td><?= e((string) $candidate['nama']) ?></td><td><?= e((string) $candidate['kelas']) ?></td><td><?= (int) $candidate['suara'] ?></td><td><?= e((string) $candidate['persentase']) ?>%</td></tr><?php endforeach; ?>
    <?php if (!$report['kandidat']): ?><tr><td colspan="5">Belum ada kandidat.</td></tr><?php endif; ?>
  </tbody><tfoot><tr><th colspan="3">Total suara</th><th><?= (int) $report['total_suara'] ?></th><th><?= $report['total_suara'] > 0 ? '100%' : '0%' ?></th></tr></tfoot></table>
  <h3>Partisipasi Pemilih</h3>
  <table><thead><tr><th>Nama Pemilih</th><th>Kelas</th><th>Status</th><th>Waktu Memilih (WIB)</th></tr></thead><tbody>
    <?php foreach ($report['pemilih'] as $participant): ?><tr><td><?= e((string) $participant['nama']) ?></td><td><?= e((string) $participant['kelas']) ?></td><td><?= (int) $participant['status_memilih'] === 1 ? 'Sudah Memilih' : 'Belum Memilih' ?></td><td><?= $participant['waktu_memilih'] ? e(laporan_tanggal(new DateTimeImmutable((string) $participant['waktu_memilih'], new DateTimeZone('Asia/Jakarta')))) : '—' ?></td></tr><?php endforeach; ?>
    <?php if (!$report['pemilih']): ?><tr><td colspan="4">Belum ada data pemilih.</td></tr><?php endif; ?>
  </tbody></table>
  <section class="signatures"><div><p>Ponorogo, <?= e($report['dicetak_pada']->format('d-m-Y')) ?><br>Ketua Panitia</p><strong>( ........................................ )</strong></div><div><p>Mengetahui,<br>Pembina</p><strong>( ........................................ )</strong></div></section>
  <p class="footnote">Dokumen dibuat oleh sistem E-Voting SMK PGRI 2 Ponorogo.</p>
</main>
<script>window.addEventListener('load',function(){if(new URLSearchParams(location.search).get('print')==='1')window.print()});</script>
</body></html>
