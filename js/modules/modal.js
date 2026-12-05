import { savePreference } from './preferences.js';

export function initModal() {
  const modal = document.querySelector('#cta-modal');
  const closeButton = document.querySelector('#modal-close');
  const contactLink = document.querySelector('#modal-contact');
  if (!modal || !closeButton || !contactLink) return;
  let previousFocus = null;
  let shown = false;
  const close = remember => {
    modal.hidden = true;
    document.body.classList.remove('modal-open');
    if (remember) savePreference({ cta: 'dismissed' }); // cookie posé côté serveur
    previousFocus?.focus();
  };
  const open = () => {
    if (shown) return;
    shown = true;
    previousFocus = document.activeElement;
    modal.hidden = false;
    closeButton.focus();
  };
  closeButton.addEventListener('click', () => close(true));
  modal.addEventListener('click', event => { if (event.target === modal) close(true); });
  contactLink.addEventListener('click', () => close(false));
  document.addEventListener('keydown', event => {
    if (modal.hidden) return;
    if (event.key === 'Escape') { close(true); return; }
    if (event.key === 'Tab') {
      const focusable = [...modal.querySelectorAll('a[href], button:not([disabled])')];
      const first = focusable[0], last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
  });
  // La proposition apparaît après un court délai, tant que le cookie `nexora_cta` n'existe pas (le serveur n'affiche pas la fenêtre sinon).
  window.setTimeout(open, 5000);
}
