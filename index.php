<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

/* ===== Exercice 2 : tableaux — données chargées depuis des fichiers externes ===== */
$services     = require __DIR__ . '/data/services.php';
$team         = require __DIR__ . '/data/team.php';
$testimonials = require __DIR__ . '/data/testimonials.php';
$stats        = require __DIR__ . '/data/stats.php';
$subjects     = require __DIR__ . '/data/subjects.php';

/* ===== Exercice 8 : cookies — thème, fenêtre CTA, compteur de visites ===== */
$themeCookie = cookie_get('nexora_theme');
$theme       = in_array($themeCookie, ['light', 'dark'], true) ? $themeCookie : '';
$ctaDismissed = cookie_get('nexora_cta') === '1';

$visits    = max(0, (int) cookie_get('nexora_visits', '0'));
$lastVisit = cookie_get('nexora_last_visit');
if (empty($_SESSION['visit_counted'])) {            // une seule fois par session
    $visits++;
    $_SESSION['visit_counted'] = true;
    cookie_set('nexora_visits', (string) $visits);
    cookie_set('nexora_last_visit', date('d/m/Y H:i'));
}

/* ===== Exercice 9 : sessions — message flash, erreurs et anciennes valeurs ===== */
$flash  = flash_pull();
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
$selectedSubject = old('sujet', cookie_get('nexora_last_subject', 'cloud'));
if (!array_key_exists($selectedSubject, $subjects)) {
    $selectedSubject = 'cloud';
}

require __DIR__ . '/includes/header.php';
?>

  <main id="contenu">
    <section id="accueil" class="hero">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="shape shape-1"></div>
      <div class="shape shape-2"></div>
      <div class="container hero-content">
        <p class="hero-tag"><?= e(greeting()) ?> ! Startup tunisienne • Cloud &amp; IA</p>
        <h1>Propulsez votre entreprise vers le <span>futur numérique</span></h1>
        <p class="hero-text">Nexora aide les PME à automatiser, sécuriser et faire grandir leur activité grâce au cloud et à l'intelligence artificielle.</p>
        <div class="hero-buttons">
          <a href="#services" class="btn btn-primary">Découvrir nos services</a>
          <a href="#contact" class="btn btn-outline">Nous contacter</a>
        </div>
      </div>
    </section>

    <section id="apropos" class="section" data-reveal>
      <div class="container">
        <h2 class="section-title">À propos</h2>
        <p class="section-sub">Une équipe passionnée, une mission claire.</p>
        <div class="about-grid">
          <div class="about-text">
            <p>Fondée en 2024 à Sousse, <strong>Nexora</strong> est née d'un constat simple : les petites entreprises n'ont pas accès aux technologies qui font gagner du temps et de l'argent.</p>
            <p>Nous concevons des solutions cloud et des outils d'IA accessibles, sécurisés et faciles à adopter, avec un accompagnement humain à chaque étape.</p>
          </div>
          <ul class="stats">
            <?php foreach ($stats as $stat): ?>
            <li><strong data-counter="<?= (int) $stat['valeur'] ?>"<?= $stat['suffixe'] !== '' ? ' data-suffix="' . e($stat['suffixe']) . '"' : '' ?>>0</strong><span><?= e($stat['libelle']) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </section>

    <section id="services" class="section section-alt" data-reveal>
      <div class="container">
        <h2 class="section-title">Nos services</h2>
        <p class="section-sub">Des solutions sur mesure pour votre croissance.</p>
        <div class="cards">
          <?php foreach ($services as $service): ?>
          <article class="card spot">
            <div class="card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $service['icone'] /* SVG interne, non saisi par l'utilisateur */ ?></svg></div>
            <h3><?= e($service['titre']) ?></h3>
            <p><?= e($service['texte']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="equipe" class="section" data-reveal>
      <div class="container">
        <h2 class="section-title">Notre équipe</h2>
        <p class="section-sub">Les personnes qui font vivre Nexora.</p>
        <div class="team">
          <?php foreach ($team as $member):
              // initiales calculées à partir du nom (chaînes + tableaux)
              $initials = implode('', array_map(fn(string $w) => mb_substr($w, 0, 1), array_slice(explode(' ', $member['nom']), 0, 2)));
          ?>
          <article class="member">
            <div class="avatar"><?= e(mb_strtoupper($initials)) ?></div>
            <h3><?= e($member['nom']) ?></h3>
            <p class="role"><?= e($member['role']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="temoignages" class="section testimonials-section" data-reveal>
      <div class="container">
        <h2 class="section-title">Ils nous font confiance</h2>
        <p class="section-sub">Les retours de celles et ceux que nous accompagnons.</p>
        <div class="testimonial" aria-roledescription="carrousel" aria-label="Témoignages clients" data-testimonials="<?= e(json_encode($testimonials, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">
          <div class="testimonial-card" aria-live="polite" aria-atomic="true">
            <span class="qmark" aria-hidden="true">“</span>
            <p class="quote" id="testimonial-quote"><?= e($testimonials[0]['quote']) ?></p>
            <p class="testimonial-author" id="testimonial-author"><?= e($testimonials[0]['name']) ?></p>
            <p class="testimonial-role" id="testimonial-role"><?= e($testimonials[0]['role']) ?></p>
          </div>
          <div class="carousel-controls">
            <button class="carousel-btn" id="testimonial-prev" type="button" aria-label="Témoignage précédent">←</button>
            <span class="carousel-status" id="testimonial-status" aria-live="polite">1 / <?= count($testimonials) ?></span>
            <button class="carousel-btn" id="testimonial-next" type="button" aria-label="Témoignage suivant">→</button>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="section section-alt" data-reveal>
      <div class="container">
        <h2 class="section-title">Contact</h2>
        <p class="section-sub">Un projet en tête ? Parlons-en.</p>
        <div class="contact-grid">
          <div class="contact-info">
            <h3>Nos coordonnées</h3>
            <p>📍 Technopole de Sousse, Tunisie</p>
            <p>✉ contact@nexora.example</p>
            <p>☎ +216 00 000 000</p>
            <p>🕘 Lun - Ven : 9h - 18h <strong>(<?= e(office_status()) ?>)</strong></p>
          </div>

          <div>
            <form class="form" id="contact-form" action="actions/contact.php" method="post" novalidate>
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <p class="form-intro">Tous les champs sont nécessaires. Nous vous répondrons rapidement.</p>
              <div class="form-feedback <?= $flash ? e($flash['type']) : '' ?>" id="form-feedback" role="status" aria-live="polite"><?= $flash ? e($flash['message']) : '' ?></div>
              <div class="field">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" value="<?= e(old('nom')) ?>" placeholder="Votre nom" autocomplete="name" minlength="2" maxlength="80" required aria-describedby="nom-error"<?= isset($errors['nom']) ? ' aria-invalid="true"' : '' ?>>
                <small class="field-error" id="nom-error"><?= e($errors['nom'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="vous@exemple.com" autocomplete="email" maxlength="120" required aria-describedby="email-error"<?= isset($errors['email']) ? ' aria-invalid="true"' : '' ?>>
                <small class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="sujet">Sujet</label>
                <select id="sujet" name="sujet">
                  <?php foreach ($subjects as $key => $label): ?>
                  <option value="<?= e($key) ?>"<?= $key === $selectedSubject ? ' selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>
                <small class="field-error" id="sujet-error"><?= e($errors['sujet'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Décrivez votre projet..." minlength="15" maxlength="1500" required aria-describedby="message-error"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= e(old('message')) ?></textarea>
                <small class="field-error" id="message-error"><?= e($errors['message'] ?? '') ?></small>
              </div>
              <button type="submit" class="btn btn-primary">Envoyer le message</button>
              <p class="form-note">Votre message est enregistré dans notre base de données.</p>
            </form>

            <form class="form newsletter" action="actions/newsletter.php" method="post">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <h3>Newsletter</h3>
              <div class="field">
                <label for="newsletter-email">Adresse e-mail</label>
                <input type="email" id="newsletter-email" name="email" placeholder="vous@exemple.com" maxlength="120" required>
              </div>
              <button type="submit" class="btn btn-outline">S'abonner</button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php if (!$ctaDismissed): ?>
  <div class="modal-backdrop" id="cta-modal" hidden>
    <section class="cta-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-description">
      <button class="modal-close" type="button" id="modal-close" aria-label="Fermer la fenêtre">×</button>
      <p class="hero-tag modal-tag">Un projet en tête ?</p>
      <h2 id="modal-title">Faisons avancer votre idée.</h2>
      <p id="modal-description">Échangeons sur vos besoins et découvrons comment Nexora peut vous accompagner.</p>
      <a class="btn btn-primary modal-action" href="#contact" id="modal-contact">Parler de mon projet</a>
    </section>
  </div>
  <?php endif; ?>

  <button class="to-top" id="to-top" type="button" aria-label="Retour en haut" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>

<?php
unset($_SESSION['old']); // les valeurs ne servent qu'une fois
require __DIR__ . '/includes/footer.php';
