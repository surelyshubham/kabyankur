function toggleMobileMenu() {
  const drawer = document.getElementById('mobile-drawer');
  const btn = document.getElementById('mobile-menu-toggle');
  if (!drawer || !btn) return;
  const isOpen = drawer.classList.toggle('open');
  btn.innerText = isOpen ? '✕' : '☰';
}

function closeMobileMenu() {
  const drawer = document.getElementById('mobile-drawer');
  const btn = document.getElementById('mobile-menu-toggle');
  if (!drawer || !btn) return;
  drawer.classList.remove('open');
  btn.innerText = '☰';
}
