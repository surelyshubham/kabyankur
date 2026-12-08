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

function filterCourses(format, btn) {
  document.querySelectorAll('.tab-pill').forEach(p => p.classList.remove('active'));
  if (btn) btn.classList.add('active');
  document.querySelectorAll('.course-card[data-format]').forEach(card => {
    card.style.display = (format === 'all' || card.getAttribute('data-format') === format) ? 'flex' : 'none';
  });
}

function toggleSample(card) {
  document.querySelectorAll('.sample-player-card').forEach(c => c.classList.remove('playing'));
  card.classList.add('playing');
}
