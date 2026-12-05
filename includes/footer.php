<?php
/** @var int $visits */
/** @var ?string $lastVisit */
?>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <footer class="footer">
    <p>&copy; <?= date('Y') ?> Nexora. Startup fictive créée dans le cadre d'un mini-projet - ISSAT Sousse.</p>
    <p class="footer-meta">
      Visite n°<?= $visits ?>
      <?php if ($lastVisit !== null): ?>· dernière visite : <?= e($lastVisit) ?><?php endif; ?>
      · <a href="admin/">Administration</a>
    </p>
  </footer>

  <script type="module" src="js/main.js"></script>
</body>
</html>
