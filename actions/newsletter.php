<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check($_POST['csrf'] ?? null)) {
    flash('error', 'Requête invalide.');
    redirect('../index.php#contact');
}

$email = trim((string) ($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
    flash('error', 'Adresse e-mail invalide pour la newsletter.');
    redirect('../index.php#contact');
}

try {
    // INSERT IGNORE : un e-mail déjà inscrit ne provoque pas d'erreur (clé UNIQUE)
    $stmt = db()->prepare('INSERT IGNORE INTO subscribers (email) VALUES (:email)');
    $stmt->execute([':email' => $email]);
    flash('success', $stmt->rowCount() === 1
        ? 'Merci, vous êtes inscrit(e) à la newsletter.'
        : 'Cette adresse est déjà inscrite.');
} catch (PDOException $e) {
    error_log('Nexora PDO : ' . $e->getMessage());
    flash('error', 'Inscription impossible pour le moment.');
}

redirect('../index.php#contact');
