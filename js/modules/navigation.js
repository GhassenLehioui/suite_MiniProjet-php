export function initNavigation() {
  const header = document.querySelector('#site-header');
  const menuButton = document.querySelector('#menu-toggle');
  const nav = document.querySelector('#main-nav');
  if (!header || !menuButton || !nav) return;

  let previousY = window.scrollY;
  const closeMenu = () => {
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Ouvrir le menu');
    nav.classList.remove('is-open');
    document.body.classList.remove('nav-open');
  };
  menuButton.addEventListener('click', () => {
    const open = menuButton.getAttribute('aria-expanded') !== 'true';
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('nav-open', open);
  });
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });

  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(() => {
      const currentY = window.scrollY;
      header.classList.toggle('header-scrolled', currentY > 20);
      if (currentY < 80 || currentY < previousY || nav.classList.contains('is-open')) header.classList.remove('header-hidden');
      else if (currentY > previousY + 5) header.classList.add('header-hidden');
      previousY = currentY;
      ticking = false;
    });
  }, { passive: true });
}
