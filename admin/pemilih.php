<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$errors = [];
$success = '';
$edit = null;
if (isset($_GET['edit'])) {
    $query = $pdo->prepare('SELECT * FROM voters WHERE id = :id');
    $query->execute(['id' => (int) $_GET['edit']]);
    $edit = $query->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Sesi formulir tidak valid. Silakan coba kembali.';
    } else {
        $action = (string) ($_POST['action'] ?? 'create');
        $id = (int) ($_POST['id'] ?? 0);
        if ($action === 'delete') {
            $query = $pdo->prepare('SELECT COUNT(*) FROM votes WHERE voter_id = :id');
            $query->execute(['id' => $id]);
            if ((int) $query->fetchColumn() > 0) {
                $errors[] = 'Pemilih yang sudah memberikan suara tidak dapat dihapus.';
            } else {
                $query = $pdo->prepare('DELETE FROM voters WHERE id = :id');
                $query->execute(['id' => $id]);
                set_flash('success', 'Data pemilih berhasil dihapus.');
                header('Location: pemilih.php');
                exit;
            }
        } else {
            $formData = [
                'nama' => trim((string) ($_POST['nama'] ?? '')),
                'kelas' => trim((string) ($_POST['kelas'] ?? '')),
                'token' => strtoupper(trim((string) ($_POST['token'] ?? ''))),
                'rfid_uid' => trim((string) ($_POST['rfid_uid'] ?? '')),
            ];
            if ($formData['nama'] === '' || $formData['kelas'] === '' || $formData['token'] === '') {
                $errors[] = 'Nama, kelas, dan token wajib diisi.';
            }
            $query = $pdo->prepare('SELECT COUNT(*) FROM voters WHERE token = :token AND id <> :id');
            $query->execute(['token' => $formData['token'], 'id' => $action === 'update' ? $id : 0]);
            if ((int) $query->fetchColumn() > 0) $errors[] = 'Token sudah digunakan.';
            if ($formData['rfid_uid'] !== '') {
                $query = $pdo->prepare('SELECT COUNT(*) FROM voters WHERE rfid_uid = :rfid AND id <> :id');
                $query->execute(['rfid' => $formData['rfid_uid'], 'id' => $action === 'update' ? $id : 0]);
                if ((int) $query->fetchColumn() > 0) $errors[] = 'UID RFID sudah digunakan.';
            }
            if (!$errors) {
                $rfid = $formData['rfid_uid'] !== '' ? $formData['rfid_uid'] : null;
                if ($action === 'update') {
                    $query = $pdo->prepare('UPDATE voters SET nama = :nama, kelas = :kelas, token = :token, rfid_uid = :rfid WHERE id = :id');
                    $query->execute(['nama' => $formData['nama'], 'kelas' => $formData['kelas'], 'token' => $formData['token'], 'rfid' => $rfid, 'id' => $id]);
                    $success = 'Data pemilih berhasil diperbarui.';
                } else {
                    $query = $pdo->prepare('INSERT INTO voters (nama, kelas, token, rfid_uid, status_memilih) VALUES (:nama, :kelas, :token, :rfid, 0)');
                    $query->execute(['nama' => $formData['nama'], 'kelas' => $formData['kelas'], 'token' => $formData['token'], 'rfid' => $rfid]);
                    $success = 'Pemilih berhasil ditambahkan.';
                }
                set_flash('success', $success);
                header('Location: pemilih.php');
                exit;
            }
            if ($action === 'update') {
                $query = $pdo->prepare('SELECT * FROM voters WHERE id = :id');
                $query->execute(['id' => $id]);
                $edit = $query->fetch() ?: null;
                if ($edit) $edit = array_merge($edit, $formData);
            } else {
                $edit = array_merge(['id' => null, 'status_memilih' => 0], $formData);
            }
        }
    }
}
$rows = $pdo->query('SELECT * FROM voters ORDER BY nama')->fetchAll();
$flash = get_flash();
$activePage = 'pemilih';
$role = 'admin';
$basePath = '../';
$pageTitle = 'Manajemen Data Pemilih';
$extraHead = '<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css"><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h1 class="page-title">Data Pemilih</h1><p class="page-subtitle mb-0">Kelola akun, kode token, serta identitas RFID siswa.</p></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-primary" href="buat_token.php"><i class="bi bi-ticket-perforated me-1"></i>Generate Token</a><a class="btn btn-outline-primary" href="daftar_rfid.php"><i class="bi bi-credit-card me-1"></i>Daftar RFID</a></div></div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<div class="row g-3">
  <div class="col-12 col-lg-4"><section class="panel"><div class="panel-header"><strong><?= $edit ? 'Edit Pemilih' : 'Tambah Pemilih' ?></strong></div><div class="panel-body">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>"><?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>"><?php endif; ?>
      <label class="form-label">Nama Siswa</label><input class="form-control mb-3" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required>
      <label class="form-label">Kelas</label><input class="form-control mb-3" name="kelas" value="<?= e($edit['kelas'] ?? '') ?>" required>
      <label class="form-label">Token</label><div class="input-group mb-3"><input class="form-control text-uppercase" id="tokenInput" name="token" value="<?= e($edit['token'] ?? '') ?>" autocapitalize="characters" autocorrect="off" spellcheck="false" required><button type="button" class="btn btn-outline-secondary" id="generateToken">Buat Acak</button></div>
      <label class="form-label">UID RFID <span class="muted">(opsional)</span></label><input class="form-control" id="rfidInput" name="rfid_uid" value="<?= e($edit['rfid_uid'] ?? '') ?>" autocomplete="off" autocapitalize="characters" autocorrect="off" spellcheck="false" placeholder="Tempel kartu atau ketik UID"><div class="small mt-2" id="rfidFeedback"><i class="bi bi-circle-fill text-secondary me-1"></i>Menunggu pembacaan RFID</div>
      <div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary flex-grow-1"><?= $edit ? 'Perbarui Pemilih' : 'Simpan Pemilih' ?></button><?php if ($edit): ?><a href="pemilih.php" class="btn btn-light">Batal</a><?php endif; ?></div>
    </form>
  </div></section></div>
  <div class="col-12 col-lg-8"><section class="panel"><div class="panel-header"><div><strong>Daftar Pemilih</strong><div class="small muted">Status hak pilih diperbarui secara otomatis setelah suara tersimpan.</div></div></div>
    <div class="table-responsive p-3"><table class="table table-hover" id="voterTable"><thead><tr><th>Nama</th><th>Kelas</th><th>Token</th><th>RFID UID</th><th>Status Hak Pilih</th><th>Aksi</th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['nama']) ?></strong></td><td><?= e($row['kelas']) ?></td><td><code><?= e($row['token']) ?></code></td><td><?= e($row['rfid_uid'] ?? '-') ?></td><td><span class="badge <?= $row['status_memilih'] ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $row['status_memilih'] ? 'Sudah Memilih' : 'Belum Memilih' ?></span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= (int) $row['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a><form method="post" class="d-inline delete-voter-form"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-outline-danger" title="Hapus" type="submit"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section></div>
</div>
<?php
$extraScripts = '<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script><script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script><script>new DataTable("#voterTable",{pageLength:10,language:{search:"Cari:",lengthMenu:"Tampilkan _MENU_ baris",info:"Menampilkan _START_–_END_ dari _TOTAL_ pemilih",zeroRecords:"Pemilih tidak ditemukan",paginate:{previous:"Sebelumnya",next:"Berikutnya"}}});document.getElementById("generateToken").addEventListener("click",function(){const chars="ABCDEFGHJKLMNPQRSTUVWXYZ23456789";let token="EV";for(let i=0;i<8;i++)token+=chars[Math.floor(Math.random()*chars.length)];document.getElementById("tokenInput").value=token});document.getElementById("rfidInput").addEventListener("input",function(){const feedback=document.getElementById("rfidFeedback");feedback.innerHTML=this.value.trim()?\'<i class="bi bi-check-circle-fill text-success me-1"></i>UID RFID terbaca — siap disimpan\':\'<i class="bi bi-circle-fill text-secondary me-1"></i>Menunggu pembacaan RFID\'});document.querySelectorAll(".delete-voter-form").forEach(function(form){form.addEventListener("submit",function(event){event.preventDefault();Swal.fire({title:"Hapus data pemilih?",text:"Pemilih yang sudah memberikan suara tidak dapat dihapus.",icon:"warning",showCancelButton:true,confirmButtonText:"Ya, hapus",cancelButtonText:"Batal",confirmButtonColor:"#DC3545"}).then(function(result){if(result.isConfirmed)form.submit()})})})</script>';
require __DIR__ . '/../includes/footer.php';
