<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar" aria-labelledby="sidebarTitle">
  <div class="sidebar-brand">
    <?php $sidebarLogo = file_exists(__DIR__ . '/../assets/img/logo-smk-pgri2.jpg') ? '../assets/img/logo-smk-pgri2.jpg' : (file_exists(__DIR__ . '/../assets/img/logo-smk.jpg') ? '../assets/img/logo-smk.jpg' : ''); ?>
    <?php if ($sidebarLogo !== ''): ?>
      <span class="brand-logo-wrap"><img src="<?= e($sidebarLogo) ?>" alt="Logo SMK PGRI 2 Ponorogo" class="brand-logo-img" onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');"><i class="bi bi-check2-square text-primary fs-5 d-none" aria-hidden="true"></i></span>
    <?php else: ?>
      <span class="brand-mark"><i class="bi bi-check2-square"></i></span>
    <?php endif; ?>
    <div><strong id="sidebarTitle">E-Voting</strong><small>SMK PGRI 2 Ponorogo</small></div>
    <button class="btn-close btn-close-white d-lg-none ms-auto" type="button" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="sidebar-label">AREA SISWA</div>
  <nav class="sidebar-nav">
    <a class="<?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>" href="dashboard.php"><i class="bi bi-grid"></i>Dashboard</a>
    <a class="<?= ($activePage ?? '') === 'kandidat' ? 'active' : '' ?>" href="kandidat.php"><i class="bi bi-person-lines-fill"></i>Pilih Kandidat</a>
    <a class="<?= ($activePage ?? '') === 'profil' ? 'active' : '' ?>" href="profil.php"><i class="bi bi-person-circle"></i>Profil Saya</a>
  </nav>
  <div class="sidebar-bottom"><a href="../logout.php"><i class="bi bi-box-arrow-right"></i>Keluar</a></div>
</aside>
