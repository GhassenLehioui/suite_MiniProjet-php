export function initTestimonials() {
  const quote = document.querySelector('#testimonial-quote');
  const author = document.querySelector('#testimonial-author');
  const role = document.querySelector('#testimonial-role');
  const status = document.querySelector('#testimonial-status');
  const previous = document.querySelector('#testimonial-prev');
  const next = document.querySelector('#testimonial-next');
  if (!quote || !author || !role || !status || !previous || !next) return;
  // Les témoignages sont fournis par PHP (data/testimonials.php) dans l'attribut data-testimonials.
  let testimonials = [];
  try { testimonials = JSON.parse(quote.closest('.testimonial').dataset.testimonials || '[]'); } catch { /* données invalides */ }
  if (testimonials.length < 2) return;
  let index = 0;
  const card = quote.closest('.testimonial-card');
  const render = () => {
    card.classList.remove('swap'); void card.offsetWidth; card.classList.add('swap');
    const item = testimonials[index];
    quote.textContent = item.quote;
    author.textContent = item.name;
    role.textContent = item.role;
    status.textContent = `${index + 1} / ${testimonials.length}`;
  };
  const go = step => { index = (index + step + testimonials.length) % testimonials.length; render(); };
  let timer;
  const play = () => { if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => go(1), 7000); };
  const stop = () => clearInterval(timer);
  const root = card.closest('.testimonial');
  root.addEventListener('mouseenter', stop);
  root.addEventListener('mouseleave', () => { stop(); play(); });
  root.addEventListener('focusin', stop);
  root.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') go(-1); if (e.key === 'ArrowRight') go(1); });
  let startX = 0;
  card.addEventListener('touchstart', e => { startX = e.touches[0].clientX; stop(); }, { passive: true });
  card.addEventListener('touchend', e => { const dx = e.changedTouches[0].clientX - startX; if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1); });
  play();
  previous.addEventListener('click', () => { index = (index - 1 + testimonials.length) % testimonials.length; render(); });
  next.addEventListener('click', () => { index = (index + 1) % testimonials.length; render(); });
}
