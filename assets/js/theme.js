(() => {
  const key = 'evoting_theme';
  const apply = (theme) => {
    const value = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', value);
    document.documentElement.setAttribute('data-bs-theme', value);
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      const dark = value === 'dark';
      button.innerHTML = dark ? '<i class="bi bi-sun-fill" aria-hidden="true"></i><span class="d-none d-sm-inline ms-1">Mode Terang</span>' : '<i class="bi bi-moon-stars-fill" aria-hidden="true"></i><span class="d-none d-sm-inline ms-1">Mode Gelap</span>';
      button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
      button.setAttribute('title', dark ? 'Mode Terang' : 'Mode Gelap');
    });
  };
  apply(document.documentElement.getAttribute('data-theme'));
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-theme-toggle]');
    if (!button) return;
    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem(key, next); } catch (_) {}
    apply(next);
  });
})();
