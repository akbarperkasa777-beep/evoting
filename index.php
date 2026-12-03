<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/auth.php';

$statusRow = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn();
$status = $statusRow === 'dibuka' ? 'dibuka' : 'ditutup';
$isOpen = $status === 'dibuka';
$statusText = $isOpen ? 'DIBUKA' : 'DITUTUP';

$candidates = $pdo->query('SELECT id, nomor_urut, nama, kelas, foto, visi, misi FROM candidates ORDER BY nomor_urut ASC')->fetchAll();

$isAdmin = !empty($_SESSION['admin_id']);
$isVoter = !$isAdmin && !empty($_SESSION['voter_id']);

$logoPath = file_exists(__DIR__ . '/assets/img/logo-smk-pgri2.jpg')
    ? 'assets/img/logo-smk-pgri2.jpg'
    : (file_exists(__DIR__ . '/assets/img/logo-smk.jpg') ? 'assets/img/logo-smk.jpg' : '');
$heroBgPath = file_exists(__DIR__ . '/assets/img/sekolah-bg.jpg') ? 'assets/img/sekolah-bg.jpg' : '';

$resolvePhoto = static function (?string $foto): string {
    $foto = trim((string) $foto);
    if ($foto === '') {
        return 'assets/img/placeholder.svg';
    }
    $relative = ltrim(str_replace('\\', '/', $foto), '/');
    if (is_file(__DIR__ . '/' . $relative)) {
        return $relative;
    }
    return 'assets/img/placeholder.svg';
};

$steps = [
    [
        'number' => '01',
        'icon' => 'bi-credit-card-2-front',
        'title' => 'Autentikasi RFID / Token',
        'desc' => 'Masuk ke portal pemilih menggunakan Kartu RFID siswa atau Kode Token unik yang diberikan panitia.',
    ],
    [
        'number' => '02',
        'icon' => 'bi-person-check',
        'title' => 'Cek Hak Pilih & Status',
        'desc' => 'Sistem memverifikasi data pemilih terdaftar, status pemilihan aktif, dan memastikan hak suara belum terpakai.',
    ],
    [
        'number' => '03',
        'icon' => 'bi-ui-checks-grid',
        'title' => 'Bilik Suara & Konfirmasi',
        'desc' => 'Pelajari visi dan misi kandidat di bilik suara, pilih satu calon pilihan Anda, lalu konfirmasikan suara.',
    ],
    [
        'number' => '04',
        'icon' => 'bi-shield-lock',
        'title' => 'Kunci Hak Pilih & Quick Count',
        'desc' => 'Setelah suara tersimpan, hak pilih otomatis terkunci untuk mencegah double voting dan masuk ke rekapitulasi.',
    ],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>(function(){try{var t=localStorage.getItem("evoting_theme");if(t!=="dark"&&t!=="light")t="light";document.documentElement.setAttribute("data-theme",t);document.documentElement.setAttribute("data-bs-theme",t)}catch(e){document.documentElement.setAttribute("data-theme","light");document.documentElement.setAttribute("data-bs-theme","light")}})();</script>

  <meta name="description" content="Portal resmi E-Voting Pemilihan Ketua Organisasi SMK PGRI 2 Ponorogo. Pemilihan digital yang aman dengan Kartu RFID atau Kode Token.">
  <title>Beranda · E-Voting SMK PGRI 2 Ponorogo</title>
  <?php if ($logoPath !== ''): ?>
    <link rel="icon" type="image/jpeg" href="<?= e($logoPath) ?>">
    <link rel="shortcut icon" type="image/jpeg" href="<?= e($logoPath) ?>">
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css?v=3" rel="stylesheet">
</head>
<body class="landing-page">
<nav class="navbar navbar-expand-lg landing-navbar" aria-label="Navigasi utama">
  <div class="container py-2">
    <a class="landing-brand" href="index.php" aria-label="Beranda E-Voting SMK PGRI 2 Ponorogo">
      <?php if ($logoPath !== ''): ?>
        <span class="brand-logo-wrap">
          <img
            src="<?= e($logoPath) ?>"
            alt="Logo SMK PGRI 2 Ponorogo"
            class="brand-logo-img"
            onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');"
          >
          <i class="bi bi-check2-square text-primary fs-5 d-none" aria-hidden="true"></i>
        </span>
      <?php else: ?>
        <span class="brand-mark"><i class="bi bi-check2-square"></i></span>
      <?php endif; ?>
      <span>
        <strong>E-Voting SMK PGRI 2 Ponorogo</strong>
        <small>Pemilihan Ketua Organisasi</small>
      </span>
    </a>
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Buka menu navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="landingNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2 gap-lg-3 py-3 py-lg-0">
        <li class="nav-item"><a class="nav-link px-lg-2" href="#alur">Alur Pemilihan</a></li>
        <li class="nav-item"><a class="nav-link px-lg-2" href="#kandidat">Kandidat</a></li>
        <li class="nav-item">
          <span class="status-pill <?= $isOpen ? 'status-pill-soft-open' : 'status-pill-soft-closed' ?>">
            <i class="bi bi-circle-fill" style="font-size: 7px;"></i>
            Pemilihan <?= e($statusText) ?>
          </span>
        </li>
        <?php if ($isAdmin): ?>
          <li class="nav-item">
            <a class="btn btn-primary btn-sm px-3" href="admin/dashboard.php">
              <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-lg-2 small text-danger" href="logout.php">Keluar</a>
          </li>
        <?php elseif ($isVoter): ?>
          <li class="nav-item">
            <a class="btn btn-primary btn-sm px-3" href="pemilih/dashboard.php">
              <i class="bi bi-person-check me-1"></i>Dashboard Pemilih
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-lg-2 small text-danger" href="logout.php">Keluar</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="btn btn-primary btn-sm px-3" href="login_pemilih.php">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login Pemilih
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-lg-2 small" href="login_admin.php">
              <i class="bi bi-shield-lock me-1"></i>Login Admin
            </a>
          </li>
          <li class="nav-item">
            <button id="themeToggleBtn" class="btn btn-outline-secondary btn-sm theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap"><i class="bi bi-moon-stars-fill" aria-hidden="true"></i><span class="ms-1">Mode Gelap</span></button>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main>
  <section class="landing-hero">
    <?php if ($heroBgPath !== ''): ?>
      <img
        src="<?= e($heroBgPath) ?>"
        alt="Gerbang SMK PGRI 2 Ponorogo"
        class="landing-hero-bg"
        onerror="this.style.display='none';"
      >
    <?php endif; ?>
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7">
          <span class="landing-hero-badge mb-3">
            <i class="bi bi-shield-check"></i>
            SMK PGRI 2 Ponorogo · Pemilihan Digital Sekolah
          </span>
          <h1>Selamat Datang di Sistem E-Voting Pemilihan Ketua Organisasi — SMK PGRI 2 Ponorogo</h1>
          <p class="lead-copy mt-3 mb-4">
            Salurkan hak suara Anda secara cepat, rahasia, dan akurat. Sistem menerapkan prinsip
            <strong>satu siswa = satu suara</strong> dengan autentikasi <strong>Kartu RFID</strong>
            atau <strong>Kode Token</strong> serta penguncian hak pilih otomatis setelah suara tersimpan.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-light btn-lg text-primary px-4" href="login_pemilih.php">
              <i class="bi bi-box-arrow-in-right me-2"></i>Mulai / Login Pemilih
            </a>
            <?php if ($isVoter): ?>
              <a class="btn btn-outline-light btn-lg px-4" href="pemilih/dashboard.php">
                <i class="bi bi-grid me-2"></i>Dashboard Pemilih
              </a>
            <?php elseif ($isAdmin): ?>
              <a class="btn btn-outline-light btn-lg px-4" href="admin/dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
              </a>
            <?php else: ?>
              <a class="btn btn-outline-light btn-lg px-4" href="#kandidat">
                <i class="bi bi-people me-2"></i>Lihat Kandidat
              </a>
            <?php endif; ?>
          </div>
          <div class="d-flex flex-wrap gap-3 gap-sm-4 mt-4 hero-note">
            <span><i class="bi bi-credit-card-2-front"></i> Kartu RFID</span>
            <span><i class="bi bi-ticket-perforated"></i> Kode Token</span>
            <span><i class="bi bi-check2-shield"></i> Satu siswa = satu suara</span>
          </div>
        </div>
        <div class="col-lg-5">
          <aside class="hero-summary-card" aria-label="Ringkasan sistem pemilihan">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
              <strong style="color: var(--navy); font-size: 15px;">Informasi Pemilihan</strong>
              <span class="status-pill <?= $isOpen ? 'status-pill-open' : 'status-pill-closed' ?>">
                <i class="bi bi-circle-fill" style="font-size: 7px;"></i>
                <?= e($statusText) ?>
              </span>
            </div>
            <div class="hero-summary-item">
              <span class="hero-summary-icon"><i class="bi bi-upc-scan"></i></span>
              <div>
                <div class="fw-bold" style="color: var(--navy);">Autentikasi Ganda Fleksibel</div>
                <div class="small muted">Masuk menggunakan tap Kartu RFID atau input Kode Token siswa.</div>
              </div>
            </div>
            <div class="hero-summary-item">
              <span class="hero-summary-icon"><i class="bi bi-lock"></i></span>
              <div>
                <div class="fw-bold" style="color: var(--navy);">Anti Double Voting</div>
                <div class="small muted">Hak pilih terkunci otomatis pada database setelah konfirmasi suara.</div>
              </div>
            </div>
            <div class="hero-summary-item">
              <span class="hero-summary-icon"><i class="bi bi-person-badge"></i></span>
              <div>
                <div class="fw-bold" style="color: var(--navy);"><?= count($candidates) ?> Kandidat Terdaftar</div>
                <div class="small muted">Tinjau visi dan misi setiap kandidat sebelum menentukan pilihan.</div>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </section>

  <section class="landing-section" id="alur">
    <div class="container">
      <div class="landing-section-heading">
        <span class="landing-section-eyebrow">Cara Memilih</span>
        <h2>Alur Pemilihan</h2>
        <p>Empat langkah singkat untuk menggunakan hak pilih secara aman dan tertib.</p>
      </div>
      <div class="row g-3 g-lg-4">
        <?php foreach ($steps as $step): ?>
          <div class="col-12 col-sm-6 col-lg-3">
            <article class="landing-step">
              <div class="landing-step-head">
                <span class="landing-step-number"><?= e($step['number']) ?></span>
                <span class="landing-step-icon"><i class="bi <?= e($step['icon']) ?>"></i></span>
              </div>
              <h3><?= e($step['title']) ?></h3>
              <p><?= e($step['desc']) ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="landing-section pt-0" id="kandidat">
    <div class="container">
      <div class="landing-section-heading">
        <span class="landing-section-eyebrow">Calon Ketua Organisasi</span>
        <h2>Ringkasan Kandidat</h2>
        <p>Pelajari profil, visi, dan misi masing-masing kandidat sebelum memberikan suara.</p>
      </div>
      <?php if (!$candidates): ?>
        <div class="panel empty-box">
          <i class="bi bi-people fs-2 d-block mb-2"></i>
          Data kandidat belum tersedia. Informasi akan tampil setelah panitia mendaftarkan kandidat.
        </div>
      <?php else: ?>
        <div class="row g-4 justify-content-center">
          <?php foreach ($candidates as $candidate): ?>
            <?php $photoSrc = $resolvePhoto($candidate['foto'] ?? null); ?>
            <div class="col-12 col-sm-6 col-lg-4">
              <article class="candidate-card h-100">
                <div class="candidate-photo-stage">
                  <img
                    class="candidate-portrait"
                    src="<?= e($photoSrc) ?>"
                    onerror="this.onerror=null;this.src='assets/img/placeholder.svg'"
                    alt="Foto Kandidat No. <?= (int) $candidate['nomor_urut'] ?> - <?= e($candidate['nama']) ?>"
                  >
                </div>
                <div class="candidate-card-body">
                  <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="candidate-number"><?= (int) $candidate['nomor_urut'] ?></span>
                    <div class="min-w-0">
                      <strong class="d-block text-truncate" style="color: var(--navy); font-size: 16px;">
                        <?= e($candidate['nama']) ?>
                      </strong>
                      <div class="small muted"><?= e($candidate['kelas']) ?></div>
                    </div>
                  </div>
                  <p class="candidate-visi-preview mb-3"><?= e($candidate['visi']) ?></p>
                  <button
                    class="btn btn-outline-primary w-100 mt-auto"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#candidateModal<?= (int) $candidate['id'] ?>"
                  >
                    <i class="bi bi-eye me-1"></i>Lihat Visi &amp; Misi
                  </button>
                </div>
              </article>
            </div>

            <div class="modal fade" id="candidateModal<?= (int) $candidate['id'] ?>" tabindex="-1" aria-labelledby="candidateModalTitle<?= (int) $candidate['id'] ?>" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 rounded-4 shadow">
                  <div class="modal-header border-bottom">
                    <div>
                      <span class="badge text-bg-primary mb-1">Kandidat No. <?= (int) $candidate['nomor_urut'] ?></span>
                      <h2 class="modal-title fs-5 fw-bold mb-0" id="candidateModalTitle<?= (int) $candidate['id'] ?>" style="color: var(--navy);">
                        <?= e($candidate['nama']) ?>
                      </h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body p-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 mb-4 pb-3 border-bottom">
                      <img
                        class="modal-candidate-photo flex-shrink-0"
                        src="<?= e($photoSrc) ?>"
                        onerror="this.onerror=null;this.src='assets/img/placeholder.svg'"
                        alt="Foto <?= e($candidate['nama']) ?>"
                      >
                      <div class="text-center text-sm-start">
                        <div class="small muted mb-1">Nomor Urut</div>
                        <div class="fw-bold fs-5 mb-2" style="color: var(--primary);">Paslon #<?= (int) $candidate['nomor_urut'] ?></div>
                        <div class="small muted mb-1">Kelas</div>
                        <div class="fw-semibold" style="color: var(--navy);"><?= e($candidate['kelas']) ?></div>
                      </div>
                    </div>
                    <div class="mb-3">
                      <h3 class="h6 fw-bold mb-2" style="color: var(--navy);">
                        <i class="bi bi-bullseye text-primary me-1"></i>Visi
                      </h3>
                      <p class="mb-0" style="line-height: 1.7;"><?= nl2br(e($candidate['visi'])) ?></p>
                    </div>
                    <div>
                      <h3 class="h6 fw-bold mb-2" style="color: var(--navy);">
                        <i class="bi bi-list-check text-primary me-1"></i>Misi
                      </h3>
                      <p class="mb-0" style="line-height: 1.7;"><?= nl2br(e($candidate['misi'])) ?></p>
                    </div>
                  </div>
                  <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <?php if (!$isAdmin): ?>
                      <a class="btn btn-primary" href="<?= $isVoter ? 'pemilih/kandidat.php' : 'login_pemilih.php' ?>">
                        <i class="bi bi-box-arrow-in-right me-1"></i><?= $isVoter ? 'Buka Bilik Suara' : 'Masuk untuk Memilih' ?>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<footer class="landing-footer">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
      <div>
        <strong class="d-block text-white">E-Voting SMK PGRI 2 Ponorogo</strong>
        <small>Pemilihan Ketua Organisasi — SMK PGRI 2 Ponorogo · Periode <?= date('Y') ?>/<?= (int) date('Y') + 1 ?></small>
      </div>
      <small class="d-flex align-items-center gap-2">
        <i class="bi bi-shield-lock-fill flex-shrink-0"></i>
        <span>Satu siswa satu hak pilih · Data dilindungi validasi sesi &amp; transaksi database anti double voting.</span>
      </small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/theme.js"></script>
</body>
</html>
