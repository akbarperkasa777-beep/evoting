<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}
if (!empty($_SESSION['voter_id'])) {
    header('Location: pemilih/dashboard.php');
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
$activeMode = ($_GET['mode'] ?? 'rfid') === 'token' ? 'token' : 'rfid';
$tokenValue = '';
$rfidValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = (string) ($_POST['mode'] ?? 'rfid');
    if (!in_array($mode, ['token', 'rfid'], true)) {
        $mode = 'rfid';
    }
    $activeMode = $mode;
    $tokenValue = strtoupper(trim((string) ($_POST['token'] ?? '')));
    $rfidValue = trim((string) ($_POST['rfid_uid'] ?? ''));

    if (!csrf_verify()) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $where = $mode === 'rfid' ? 'rfid_uid = :identity' : 'token = :identity';
        $identity = $mode === 'rfid' ? $rfidValue : $tokenValue;

        if ($identity === '') {
            $error = $mode === 'rfid'
                ? 'Tempelkan Kartu RFID pada reader atau masukkan UID RFID terlebih dahulu.'
                : 'Masukkan Kode Token pemilih terlebih dahulu.';
        } else {
            $stmt = $pdo->prepare("SELECT id, nama, kelas, status_memilih FROM voters WHERE {$where}");
            $stmt->execute(['identity' => $identity]);
            $voter = $stmt->fetch();

            if (!$voter) {
                $error = $mode === 'rfid'
                    ? 'UID Kartu RFID tidak terdaftar. Periksa kembali kartu Anda atau hubungi panitia.'
                    : 'Kode Token tidak valid atau tidak terdaftar. Periksa kembali token Anda.';
            } elseif (!$isOpen) {
                $error = 'Pemilihan saat ini sedang DITUTUP. Portal pemilih belum dibuka atau periode pemilihan telah berakhir.';
            } elseif ((int) $voter['status_memilih'] === 1) {
                $error = 'Hak pilih atas nama ' . $voter['nama'] . ' (' . $voter['kelas'] . ') sudah digunakan. Satu siswa hanya memiliki satu hak suara.';
            } else {
                session_regenerate_id(true);
                unset($_SESSION['admin_id'], $_SESSION['admin_username']);
                $_SESSION['voter_id'] = (int) $voter['id'];
                $_SESSION['voter_name'] = $voter['nama'];
                $_SESSION['voter_class'] = $voter['kelas'];
                $_SESSION['login_method'] = $mode === 'rfid' ? 'RFID' : 'Token';
                header('Location: pemilih/dashboard.php');
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>(function(){try{var t=localStorage.getItem("evoting_theme");if(t!=="dark"&&t!=="light")t="light";document.documentElement.setAttribute("data-theme",t);document.documentElement.setAttribute("data-bs-theme",t)}catch(e){document.documentElement.setAttribute("data-theme","light");document.documentElement.setAttribute("data-bs-theme","light")}})();</script>

  <title>Login Pemilih · E-Voting SMK PGRI 2 Ponorogo</title>
  <?php if ($logoPath !== ''): ?>
    <link rel="icon" type="image/jpeg" href="<?= e($logoPath) ?>">
    <link rel="shortcut icon" type="image/jpeg" href="<?= e($logoPath) ?>">
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css?v=3" rel="stylesheet">
</head>
<body class="auth-page voter-auth">
<main class="auth-wrapper">
  <section class="auth-shell" aria-label="Halaman Login Pemilih">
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
              <small>Pemilihan Ketua Organisasi</small>
            </div>
          </div>
          <span class="status-pill <?= $isOpen ? 'status-pill-open' : 'status-pill-closed' ?>">
            <i class="bi bi-circle-fill" style="font-size: 7px;"></i>
            <?= e($statusText) ?>
          </span>
        </div>
        <h1>Portal Autentikasi Pemilih</h1>
        <p class="auth-aside-lead">
          Gunakan hak pilih siswa <strong>SMK PGRI 2 Ponorogo</strong> secara rahasia dan bertanggung jawab.
          Sistem menerapkan aturan <strong>satu siswa = satu suara</strong>.
        </p>
      </div>

      <div class="auth-feature-list">
        <div class="auth-feature-item">
          <i class="bi bi-credit-card-2-front"></i>
          <div>
            <strong>Kartu RFID Siswa</strong>
            <span>Tempelkan kartu pada RFID reader USB atau masukkan UID kartu secara manual.</span>
          </div>
        </div>
        <div class="auth-feature-item">
          <i class="bi bi-ticket-perforated"></i>
          <div>
            <strong>Kode Token Unik</strong>
            <span>Gunakan kode token resmi dari panitia apabila tidak membawa kartu RFID.</span>
          </div>
        </div>
        <div class="auth-feature-item">
          <i class="bi bi-shield-lock"></i>
          <div>
            <strong>Pencegahan Double Voting</strong>
            <span>Hak pilih langsung terkunci otomatis setelah suara tersimpan di database.</span>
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
        <span class="auth-role-tag">Portal Pemilih · SMK PGRI 2</span>
      </div>

      <h2 class="auth-title">Masuk ke Bilik Suara</h2>
      <p class="auth-subtitle">Pilih metode autentikasi menggunakan Kartu RFID atau Kode Token.</p>

      <?php if (!$isOpen && !$error): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
          <i class="bi bi-lock-fill mt-1 flex-shrink-0"></i>
          <div>
            <strong>Pemilihan Sedang Ditutup.</strong>
            Saat ini akses masuk pemilih belum dibuka atau periode pemilihan telah berakhir.
          </div>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
          <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
          <div><?= e($error) ?></div>
        </div>
      <?php endif; ?>

      <ul class="nav nav-pills login-tabs mb-3" id="loginTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button
            type="button"
            class="nav-link <?= $activeMode === 'rfid' ? 'active' : '' ?>"
            data-mode="rfid"
            role="tab"
            aria-selected="<?= $activeMode === 'rfid' ? 'true' : 'false' ?>"
          >
            <i class="bi bi-credit-card-2-front"></i> Login Kartu RFID
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button
            type="button"
            class="nav-link <?= $activeMode === 'token' ? 'active' : '' ?>"
            data-mode="token"
            role="tab"
            aria-selected="<?= $activeMode === 'token' ? 'true' : 'false' ?>"
          >
            <i class="bi bi-ticket-perforated"></i> Login Token
          </button>
        </li>
      </ul>

      <form method="post" id="voterLoginForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="mode" id="loginMode" value="<?= e($activeMode) ?>">

        <div id="rfidField" class="<?= $activeMode === 'rfid' ? '' : 'd-none' ?>">
          <div class="auth-helper-box">
            <i class="bi bi-info-circle me-1 text-primary"></i>
            Kolom UID sudah terfokus otomatis. Tempelkan kartu pada <strong>RFID reader USB</strong> atau ketik UID secara manual lalu tekan Enter.
          </div>
          <label class="form-label fw-semibold" for="rfidInput">UID Kartu RFID</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
            <input
              class="form-control"
              name="rfid_uid"
              id="rfidInput"
              value="<?= e($rfidValue) ?>"
              placeholder="Tempel kartu atau ketik UID (mis. RFID001)"
              autocomplete="off"
              autocapitalize="characters"
              autocorrect="off"
              spellcheck="false"
              enterkeyhint="go"
              <?= $activeMode === 'rfid' ? 'autofocus' : 'disabled' ?>
            >
          </div>
        </div>

        <div id="tokenField" class="<?= $activeMode === 'token' ? '' : 'd-none' ?>">
          <div class="auth-helper-box">
            <i class="bi bi-info-circle me-1 text-primary"></i>
            Masukkan <strong>Kode Token</strong> unik siswa yang tertera pada kartu akses pemilihan dari panitia.
          </div>
          <label class="form-label fw-semibold" for="tokenInput">Kode Token</label>
          <div class="input-group input-group-lg">
            <span class="input-group-text"><i class="bi bi-ticket-perforated"></i></span>
            <input
              class="form-control text-uppercase"
              name="token"
              id="tokenInput"
              value="<?= e($tokenValue) ?>"
              placeholder="Contoh: EVOTE001"
              autocomplete="off"
              autocapitalize="characters"
              autocorrect="off"
              spellcheck="false"
              enterkeyhint="go"
              <?= $activeMode === 'token' ? 'autofocus' : 'disabled' ?>
            >
          </div>
        </div>

        <button class="btn btn-primary w-100 btn-lg mt-4" type="submit">
          <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard Pemilih
        </button>
      </form>

      <div class="auth-divider-links">
        <a class="text-decoration-none" href="index.php">
          <i class="bi bi-house me-1"></i>Kembali ke Beranda
        </a>
        <a class="text-decoration-none fw-semibold" href="login_admin.php">
          <i class="bi bi-shield-lock me-1"></i>Masuk sebagai Administrator
        </a>
      </div>
    </div>
  </section>
</main>

<script>
(function () {
  const modeInput = document.getElementById('loginMode');
  const rfidField = document.getElementById('rfidField');
  const tokenField = document.getElementById('tokenField');
  const rfidInput = document.getElementById('rfidInput');
  const tokenInput = document.getElementById('tokenInput');
  const buttons = document.querySelectorAll('[data-mode]');

  function setMode(mode) {
    const isRfid = mode === 'rfid';
    modeInput.value = isRfid ? 'rfid' : 'token';
    buttons.forEach(function (btn) {
      const active = btn.dataset.mode === modeInput.value;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    rfidField.classList.toggle('d-none', !isRfid);
    tokenField.classList.toggle('d-none', isRfid);
    rfidInput.disabled = !isRfid;
    tokenInput.disabled = isRfid;

    const target = isRfid ? rfidInput : tokenInput;
    target.focus();
    if (target.value) {
      target.select();
    }
  }

  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      setMode(button.dataset.mode);
    });
  });

  const activeInput = modeInput.value === 'token' ? tokenInput : rfidInput;
  activeInput.focus();
  if (activeInput.value) {
    activeInput.select();
  }
})();
</script>
<script src="assets/js/theme.js"></script>
</body>
</html>
