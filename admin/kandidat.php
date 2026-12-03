<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();
$rows = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.id) AS suara FROM candidates c ORDER BY nomor_urut')->fetchAll();
$flash = get_flash();
$activePage = 'kandidat';
$role = 'admin';
$basePath = '../';
$pageTitle = 'Manajemen Kandidat';
$extraHead = '<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css"><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h1 class="page-title">Data Kandidat</h1><p class="page-subtitle mb-0">Kelola calon pemimpin dan informasi kampanye.</p></div><a class="btn btn-primary" href="tambah_kandidat.php"><i class="bi bi-plus-lg me-1"></i>Tambah Kandidat</a></div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<section class="panel">
  <div class="panel-header"><div><strong>Daftar Kandidat</strong><div class="small muted">Foto portrait ditampilkan dengan rasio 3:4</div></div></div>
  <div class="table-responsive p-3"><table class="table table-hover" id="candidateTable"><thead><tr><th>Foto</th><th>No.</th><th>Nama Kandidat</th><th>Kelas</th><th>Suara</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($rows as $row): ?>
    <tr><td><img class="candidate-thumb" src="<?= $row['foto'] ? '../' . e($row['foto']) : '../assets/img/placeholder.svg' ?>" onerror="this.onerror=null;this.src='../assets/img/placeholder.svg'" alt="Foto <?= e($row['nama']) ?>"></td><td><span class="badge text-bg-light"><?= (int) $row['nomor_urut'] ?></span></td><td><strong><?= e($row['nama']) ?></strong></td><td><?= e($row['kelas']) ?></td><td><?= (int) $row['suara'] ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" title="Edit kandidat" href="edit_kandidat.php?id=<?= (int) $row['id'] ?>"><i class="bi bi-pencil"></i></a>
      <form class="d-inline delete-form" method="post" action="hapus_kandidat.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus kandidat"><i class="bi bi-trash"></i></button></form></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
</section>
<?php
$extraScripts = '<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script><script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script><script>new DataTable("#candidateTable",{pageLength:10,language:{search:"Cari:",lengthMenu:"Tampilkan _MENU_ baris",info:"Menampilkan _START_–_END_ dari _TOTAL_ kandidat",infoEmpty:"Belum ada kandidat",zeroRecords:"Kandidat tidak ditemukan",paginate:{previous:"Sebelumnya",next:"Berikutnya"}}});document.querySelectorAll(".delete-form").forEach(function(form){form.addEventListener("submit",function(event){event.preventDefault();Swal.fire({title:"Hapus kandidat?",text:"Tindakan ini tidak dapat dibatalkan.",icon:"warning",showCancelButton:true,confirmButtonText:"Ya, hapus",cancelButtonText:"Batal",confirmButtonColor:"#DC3545"}).then(function(result){if(result.isConfirmed)form.submit()})})})</script>';
require __DIR__ . '/../includes/footer.php';
