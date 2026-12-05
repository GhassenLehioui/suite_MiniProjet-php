/**
 * Envoie une préférence au serveur (cookie posé par actions/preferences.php).
 * Le jeton CSRF vient de la session PHP, exposé dans <meta name="csrf-token">.
 */
export function savePreference(values) {
  const token = document.querySelector('meta[name="csrf-token"]')?.content;
  if (!token) return Promise.resolve(false);
  const body = new URLSearchParams({ csrf: token, ...values });
  return fetch('actions/preferences.php', { method: 'POST', body, credentials: 'same-origin' })
    .then(response => response.ok)
    .catch(() => false);
}
