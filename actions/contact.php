<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

// Exercice 5 : formulaires — méthode POST obligatoire
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php#contact');
}

if (!csrf_check($_POST['csrf'] ?? null)) {
    flash('error', 'Session expirée, veuillez réessayer.');
    redirect('../index.php#contact');
}

// Anti-spam simple basé sur la session : 15 s minimum entre deux envois
if (isset($_SESSION['last_submit']) && time() - $_SESSION['last_submit'] < 15) {
    flash('error', 'Merci de patienter quelques secondes avant un nouvel envoi.');
    redirect('../index.php#contact');
}

[$data, $errors] = validate_contact($_POST);

if ($errors !== []) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $data;
    flash('error', 'Veuillez corriger les champs signalés avant de continuer.');
    redirect('../index.php#contact');
}

// Exercice 4 : fichiers externes — journal texte (toujours écrit)
$line = sprintf(
    "[%s] %s <%s> (%s) : %s\n",
    date('Y-m-d H:i:s'),
    $data['nom'],
    $data['email'],
    $data['sujet'],
    str_replace(["\r", "\n"], ' ', $data['message'])
);
@file_put_contents(app_config()['mail_log'], $line, FILE_APPEND | LOCK_EX);

// Exercice 11 : PDO — requête préparée
try {
    $stmt = db()->prepare(
        'INSERT INTO messages (nom, email, sujet, message, ip)
         VALUES (:nom, :email, :sujet, :message, :ip)'
    );
    $stmt->execute([
        ':nom'     => $data['nom'],
        ':email'   => $data['email'],
        ':sujet'   => $data['sujet'],
        ':message' => $data['message'],
        ':ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
    flash('success', 'Merci ' . $data['nom'] . ' ! Votre message a bien été enregistré.');
} catch (PDOException $e) {
    error_log('Nexora PDO : ' . $e->getMessage());
    flash('error', 'Le message a été reçu mais la base de données est indisponible.');
}

// Exercice 8 : cookie — mémorise le dernier sujet choisi
cookie_set('nexora_last_subject', $data['sujet'], 60 * 60 * 24 * 30);

$_SESSION['last_submit'] = time();
unset($_SESSION['old'], $_SESSION['errors']);

// Pattern Post/Redirect/Get : évite le renvoi du formulaire au rafraîchissement
redirect('../index.php#contact');
