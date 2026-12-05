<?php
declare(strict_types=1);

/**
 * Point d'entrée commun : à inclure en premier dans chaque page PHP.
 * Exercice 4 (fichiers externes) + Exercice 9 (sessions).
 */
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

date_default_timezone_set(app_config()['app']['timezone']);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
