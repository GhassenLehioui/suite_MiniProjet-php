import { savePreference } from './preferences.js';

export function initTheme() {
  const root = document.documentElement;
  const button = document.querySelector('#theme-toggle');
  const media = window.matchMedia('(prefers-color-scheme: dark)');
  const apply = theme => {
    root.dataset.theme = theme;
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', theme === 'dark' ? '#0b1220' : '#ffffff');
    button?.setAttribute('aria-pressed', String(theme === 'dark'));
  };
  // Le serveur renseigne data-theme à partir du cookie ; sinon on suit le thème du système.
  apply(root.dataset.theme || (media.matches ? 'dark' : 'light'));
  button?.addEventListener('click', () => {
    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    apply(next);
    savePreference({ theme: next });
  });
}
