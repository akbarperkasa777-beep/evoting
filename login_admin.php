<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/auth.php';

if (!empty($_SESSION['voter_id'])) {
    header('Location: pemilih/dashboard.php');
    exit;
}
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

$statusRow = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn();
$electionStatus = $statusRow === 'dibuka' ? 'dibuka' : 'ditutup';
$isOpen = $electionStatus === 'dibuka';
$statusText = $isOpen ? 'DIBUKA' : 'DITUTUP';
$logoPath = file_exists(__DIR__ . '/assets/img/logo-smk-pgri2.jpg')
    ? 'assets/img/logo-smk-pgri2.jpg'
    : (file_exists(__DIR__ . '/assets/img/logo-smk.jpg') ? 'assets/img/logo-smk.jpg' : '');

$error = '';
$usernameValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValue = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_verify()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif ($usernameValue === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = :username');
        $stmt->execute(['username' => $usernameValue]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            unset($_SESSION['voter_id'], $_SESSION['voter_name'], $_SESSION['voter_class'], $_SESSION['login_method']);
            header('Location: admin/dashboard.php');
            exit;
        }
        $error = 'Username atau password administrator salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>(function(){try{var t=localStorage.getItem("evoting_theme");if(t!=="dark"&&t!=="light")t="light";document.documentElement.setAttribute("data-theme",t);document.documentElement.setAttribute("data-bs-theme",t)}catch(e){document.documentElement.setAttribute("data-theme","light");document.documentElement.setAttribute("data-bs-theme","light")}})();</script>

  <title>Login Admin · E-Voting SMK PGRI 2 Ponorogo</title>
  <?php if ($logoPath !== ''): ?>
    <link rel="icon" type="image/jpeg" href="<?= e($logoPath) ?>">
    <link rel="shortcut icon" type="image/jpeg" href="<?= e($logoPath) ?>">
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css?v=3" rel="stylesheet">
</head>
<body class="auth-page">
<main class="auth-wrapper">
  <section class="auth-shell" aria-label="Halaman Login Administrator">
    <aside class="auth-aside">
      <div>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
          <div class="auth-aside-brand">
            <?php if ($logoPath !== ''): ?>
              <span class="auth-logo-wrap">
                <img src="<?= e($logoPath) ?>" alt="Logo SMK PGRI 2 Ponorogo" class="brand-logo-img" onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');">
                <i class="bi bi-check2-square text-primary fs-3 d-none" aria-hidden="true"></i>
              </span>
            <?php else: ?>
              <span class="brand-mark"><i class="bi bi-check2-square"></i></span>
            <?php endif; ?>
            <div>
              <strong>E-Voting SMK PGRI 2 Ponorogo</strong>
              <small>Panel Administrator</small>
            </div>
          </div>
          <span class="status-pill <?= $isOpen ? 'status-pill-open' : 'status-pill-closed' ?>">
            <i class="bi bi-circle-fill" style="font-size: 7px;"></i>
            <?= e($statusText) ?>
          </span>
        </div>
        <h1>Pusat Kendali Panitia Pemilihan</h1>
        <p class="auth-aside-lead">
          Masuk sebagai administrator <strong>SMK PGRI 2 Ponorogo</strong> untuk mengelola daftar kandidat,
          pemilih, token/RFID, status pemilihan, serta rekapitulasi Quick Count.
        </p>
      </div>

      <div class="auth-feature-list">
        <div class="auth-feature-item">
          <i class="bi bi-people"></i>
          <div>
            <strong>Manajemen Kandidat &amp; Pemilih</strong>
            <span>Kelola profil paslon, impor/daftar RFID, serta pembuatan token pemilih.</span>
          </div>
        </div>
        <div class="auth-feature-item">
          <i class="bi bi-sliders"></i>
          <div>
            <strong>Kontrol Status Pemilihan</strong>
            <span>Buka atau tutup akses bilik suara secara real-time melalui pengaturan sistem.</span>
          </div>
        </div>
        <div class="auth-feature-item">
          <i class="bi bi-bar-chart-line"></i>
          <div>
            <strong>Monitoring &amp; Quick Count</strong>
            <span>Pantau partisipasi pemilih dan hasil perolehan suara secara aman.</span>
          </div>
        </div>
      </div>

      <div class="d-none d-lg-block">
        <a class="btn btn-outline-light btn-sm px-3" href="index.php">
          <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
        </a>
      </div>
    </aside>

    <div class="auth-main">
      <div class="auth-topbar">
        <button class="btn btn-outline-secondary btn-sm theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap"><i class="bi bi-moon-stars-fill" aria-hidden="true"></i><span class="d-none d-sm-inline ms-1">Mode Gelap</span></button>
        <a class="auth-back-link" href="index.php">
          <i class="bi bi-arrow-left"></i>Kembali ke Beranda
        </a>
        <span class="auth-role-tag">Administrator · SMK PGRI 2</span>
      </div>

      <h2 class="auth-title">Login Administrator</h2>
      <p class="auth-subtitle">Masukkan kredensial akun panitia untuk mengakses panel kontrol.</p>

      <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
          <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
          <div><?= e($error) ?></div>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="mb-3">
          <label class="form-label fw-semibold" for="adminUsername">Username</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input
              class="form-control"
              id="adminUsername"
              name="username"
              value="<?= e($usernameValue) ?>"
              placeholder="Masukkan username admin"
              autocomplete="username"
              autocapitalize="none"
              autocorrect="off"
              spellcheck="false"
              enterkeyhint="next"
              autofocus
              required
            >
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold" for="adminPassword">Password</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-key"></i></span>
            <input
              type="password"
              class="form-control"
              id="adminPassword"
              name="password"
              placeholder="Masukkan password"
              autocomplete="current-password"
              enterkeyhint="go"
              required
            >
            <button
              class="btn btn-outline-secondary"
              type="button"
              id="togglePassword"
              aria-label="Tampilkan password"
            >
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button class="btn btn-primary w-100 btn-lg" type="submit">
          <i class="bi bi-shield-check me-2"></i>Masuk sebagai Admin
        </button>
      </form>

      <div class="auth-divider-links">
        <a class="text-decoration-none" href="index.php">
          <i class="bi bi-house me-1"></i>Kembali ke Beranda
        </a>
        <a class="text-decoration-none fw-semibold" href="login_pemilih.php">
          <i class="bi bi-person-badge me-1"></i>Masuk sebagai Pemilih
        </a>
      </div>
    </div>
  </section>
</main>

<script>
const adminUsernameInput = document.getElementById('adminUsername');
const adminPasswordInput = document.getElementById('adminPassword');

adminUsernameInput.addEventListener('keydown', function (e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    adminPasswordInput.focus();
  }
});

document.getElementById('togglePassword').addEventListener('click', function () {
  const visible = adminPasswordInput.type === 'password';
  adminPasswordInput.type = visible ? 'text' : 'password';
  this.innerHTML = visible ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
});
</script>
<script src="assets/js/theme.js"></script>
</body>
</html>
