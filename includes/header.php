<?php
declare(strict_types=1);
$role = $role ?? 'admin';
$basePath = $basePath ?? ($role === 'admin' ? '../' : '../');
$pageTitle = $pageTitle ?? 'Dashboard';
$sidebarFile = $role === 'admin' ? 'sidebar_admin.php' : 'sidebar_pemilih.php';
$logoFile = file_exists(__DIR__ . '/../assets/img/logo-smk-pgri2.jpg')
    ? 'assets/img/logo-smk-pgri2.jpg'
    : (file_exists(__DIR__ . '/../assets/img/logo-smk.jpg') ? 'assets/img/logo-smk.jpg' : '');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>(function(){try{var t=localStorage.getItem("evoting_theme");if(t!=="dark"&&t!=="light")t="light";document.documentElement.setAttribute("data-theme",t);document.documentElement.setAttribute("data-bs-theme",t)}catch(e){document.documentElement.setAttribute("data-theme","light");document.documentElement.setAttribute("data-bs-theme","light")}})();</script>

  <title><?= e($pageTitle) ?> · E-Voting SMK PGRI 2 Ponorogo</title>
  <?php if ($logoFile !== ''): ?>
    <link rel="icon" type="image/jpeg" href="<?= e($basePath . $logoFile) ?>">
    <link rel="shortcut icon" type="image/jpeg" href="<?= e($basePath . $logoFile) ?>">
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="<?= e($basePath) ?>assets/css/style.css?v=3" rel="stylesheet">
  <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="app-shell">
  <?php require __DIR__ . '/' . $sidebarFile; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="d-flex align-items-center gap-3 min-w-0">
        <button class="btn btn-light mobile-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu"><i class="bi bi-list"></i></button>
        <div class="min-w-0"><small class="eyebrow"><?= $role === 'admin' ? 'PANEL ADMINISTRATOR · SMK PGRI 2 PONOROGO' : 'AREA PEMILIH · SMK PGRI 2 PONOROGO' ?></small><div class="topbar-title"><?= e($pageTitle) ?></div></div>
      </div>
      <div class="topbar-user"><button class="btn btn-outline-secondary btn-sm theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap"><i class="bi bi-moon-stars-fill" aria-hidden="true"></i><span class="d-none d-sm-inline ms-1">Mode Gelap</span></button><span class="avatar"><i class="bi bi-person-fill"></i></span><span><?= e($role === 'admin' ? ($_SESSION['admin_username'] ?? 'Admin') : ($_SESSION['voter_name'] ?? 'Pemilih')) ?></span></div>
    </header>
    <div class="content">
