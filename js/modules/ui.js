export function showToast(message) {
  const toast = document.querySelector('#toast');
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(showToast.timer);
  showToast.timer = setTimeout(() => toast.classList.remove('show'), 3500);
}

export function initUI() {
  const bar = document.querySelector('#progress');
  const top = document.querySelector('#to-top');
  const links = [...document.querySelectorAll('.nav a[href^="#"]:not(.nav-cta)')];
  const sections = links.map(a => document.querySelector(a.getAttribute('href'))).filter(Boolean);

  let ticking = false;
  const onScroll = () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    if (bar) bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
    if (top) top.hidden = scrollY < 600;
    const mark = scrollY + innerHeight * 0.35;
    const current = sections.filter(s => s.offsetTop <= mark).pop();
    links.forEach(a => a.classList.toggle('active', current && a.hash === `#${current.id}`));
    ticking = false;
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();
  top?.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));

  // Effet « spotlight » sous le curseur sur les cartes
  document.querySelectorAll('.spot').forEach(card => {
    card.addEventListener('pointermove', e => {
      const r = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - r.left}px`);
      card.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
  });
}
