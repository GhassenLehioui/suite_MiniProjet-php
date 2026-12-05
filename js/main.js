import { initNavigation } from './modules/navigation.js';
import { initReveal } from './modules/reveal.js';
import { initCounters } from './modules/counters.js';
import { initTestimonials } from './modules/testimonials.js';
import { initContactForm } from './modules/contact-form.js';
import { initTheme } from './modules/theme.js';
import { initUI, showToast } from './modules/ui.js';
import { initModal } from './modules/modal.js';

document.addEventListener('DOMContentLoaded', () => {
  initTheme();
  initNavigation();
  initUI();
  initReveal();
  initCounters();
  initTestimonials();
  initContactForm();
  initModal();
  const feedback = document.querySelector('#form-feedback.success');
  if (feedback?.textContent.trim()) showToast(feedback.textContent.trim());
});
