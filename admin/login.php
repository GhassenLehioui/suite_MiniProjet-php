<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

/* Exercice 10 : sessions — authentification administrateur (PDO + password_verify) */
if (is_admin()) {
    redirect('index.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // Limite les tentatives par session
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;

    if (!csrf_check($_POST['csrf'] ?? null)) {
        $error = 'Session expirée, veuillez réessayer.';
    } elseif ($_SESSION['login_attempts'] > 5) {
        $error = 'Trop de tentatives. Fermez le navigateur puis réessayez plus tard.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);          // protège contre la fixation de session
                $_SESSION['admin_id']   = (int) $admin['id'];
                $_SESSION['admin_name'] = $admin['username'];
                unset($_SESSION['login_attempts']);
                redirect('index.php');
            }
            $error = 'Identifiants incorrects.';
        } catch (PDOException $e) {
            error_log('Nexora PDO : ' . $e->getMessage());
            $error = 'Base de données indisponible.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= e(cookie_get('nexora_theme', '')) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Nexora</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body class="admin-body">
  <main class="admin-login">
    <form class="form" method="post" action="login.php">
      <h1 class="admin-title">Connexion</h1>
      <?php if ($error): ?><div class="form-feedback error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="field">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" autocomplete="username" required>
      </div>
      <div class="field">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary">Se connecter</button>
      <p class="form-note"><a href="../index.php">← Retour au site</a></p>
    </form>
  </main>
</body>
</html>
