const validators = {
  nom: value => value.trim().length >= 2 && value.trim().length <= 80 || 'Saisissez un nom de 2 à 80 caractères.',
  email: value => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim()) || 'Saisissez une adresse e-mail valide.',
  message: value => value.trim().length >= 15 && value.trim().length <= 1500 || 'Le message doit contenir entre 15 et 1 500 caractères.'
};

export function initContactForm() {
  const form = document.querySelector('#contact-form');
  const feedback = document.querySelector('#form-feedback');
  if (!form || !feedback) return;
  const fields = ['nom', 'email', 'message'].map(id => form.elements.namedItem(id));
  const validate = field => {
    const result = validators[field.id](field.value);
    const error = document.querySelector(`#${field.id}-error`);
    const valid = result === true;
    field.setAttribute('aria-invalid', String(!valid));
    if (error) error.textContent = valid ? '' : result;
    return valid;
  };
  fields.forEach(field => {
    field.addEventListener('blur', () => validate(field));
    field.addEventListener('input', () => {
      if (field.getAttribute('aria-invalid') === 'true') validate(field);
    });
  });
  form.addEventListener('submit', event => {
    const results = fields.map(validate);
    if (results.some(valid => !valid)) {
      // Pré-validation côté navigateur : on bloque l'envoi seulement si un champ est invalide.
      event.preventDefault();
      feedback.textContent = 'Veuillez corriger les champs signalés avant de continuer.';
      feedback.className = 'form-feedback error';
      fields[results.findIndex(valid => !valid)].focus();
      return;
    }
    // Champs valides : le formulaire part vers actions/contact.php (PHP + PDO).
    const submit = form.querySelector('[type="submit"]');
    submit.classList.add('loading');
  });
}
