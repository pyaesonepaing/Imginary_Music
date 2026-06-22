// ============================
// Profile dropdown
// ============================
const userBtn = document.getElementById('rvUserBtn');
const userMenu = document.getElementById('rvUserMenu');

if (userBtn && userMenu) {
  userBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    userMenu.hidden = !userMenu.hidden;
  });

  document.addEventListener('click', (e) => {
    const inside = userBtn.contains(e.target) || userMenu.contains(e.target);
    if (!inside) userMenu.hidden = true;
  });
}


// ============================
// Mega category panels
// ============================
(function () {
  const items = document.querySelectorAll('[data-mega]');

  function closeAll() {
    items.forEach(i => i.classList.remove('is-open'));
  }

  items.forEach(item => {
    const btn = item.querySelector('[data-mega-btn]');
    const panel = item.querySelector('[data-mega-panel]');
    if (!btn || !panel) return;

    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();

      const wasOpen = item.classList.contains('is-open');
      closeAll();

      if (!wasOpen) item.classList.add('is-open');
    });

    panel.addEventListener('click', (e) => e.stopPropagation());
  });

  document.addEventListener('click', closeAll);
})();
  

setTimeout(() => {
    document.querySelectorAll('.app-alert').forEach(el => {
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    });
}, 3000);