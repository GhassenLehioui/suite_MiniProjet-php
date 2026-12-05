<?php
declare(strict_types=1);

/* ---------- Exercice 1 : affichage et variables ---------- */

/** Échappe une valeur pour l'afficher en HTML (protection XSS). */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Charge la configuration une seule fois (fichier externe). */
function app_config(): array
{
    static $config = null;
    return $config ??= require __DIR__ . '/../config/config.php';
}

/* ---------- Exercice 3 : structures de contrôle ---------- */

/** Salutation selon l'heure : if / elseif / else. */
function greeting(?int $hour = null): string
{
    $hour ??= (int) date('G');
    if ($hour < 5) {
        return 'Bonne nuit';
    } elseif ($hour < 12) {
        return 'Bonjour';
    } elseif ($hour < 18) {
        return 'Bon après-midi';
    }
    return 'Bonsoir';
}

/** Statut d'ouverture des bureaux (Lun-Ven 9h-18h) : switch + match. */
function office_status(?DateTimeImmutable $now = null): string
{
    $now ??= new DateTimeImmutable('now');
    $day  = (int) $now->format('N');   // 1 (lundi) … 7 (dimanche)
    $hour = (int) $now->format('G');

    switch (true) {
        case $day >= 6:
            return 'Fermé (week-end)';
        case $hour >= 9 && $hour < 18:
            return 'Ouvert maintenant';
        default:
            return 'Fermé pour le moment';
    }
}

/* ---------- Exercice 8 : cookies ---------- */

function cookie_set(string $name, string $value, ?int $lifetime = null): void
{
    $lifetime ??= app_config()['cookies']['lifetime'];
    setcookie($name, $value, [
        'expires'  => time() + $lifetime,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[$name] = $value; // disponible immédiatement dans la requête courante
}

function cookie_get(string $name, ?string $default = null): ?string
{
    return isset($_COOKIE[$name]) && is_string($_COOKIE[$name]) ? $_COOKIE[$name] : $default;
}

/* ---------- Exercice 9 : sessions (messages flash, CSRF) ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Lit puis supprime le message flash. */
function flash_pull(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_check(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('login.php');
    }
}

/** Anciennes valeurs d'un formulaire (conservées en session après une erreur). */
function old(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old'][$key] ?? $default);
}

/* ---------- Exercice 5 : formulaires — validation côté serveur ---------- */

/**
 * @return array{0: array<string,string>, 1: array<string,string>} [données nettoyées, erreurs]
 */
function validate_contact(array $input): array
{
    $subjects = require __DIR__ . '/../data/subjects.php';

    $data = [
        'nom'     => trim((string) ($input['nom'] ?? '')),
        'email'   => trim((string) ($input['email'] ?? '')),
        'sujet'   => (string) ($input['sujet'] ?? ''),
        'message' => trim((string) ($input['message'] ?? '')),
    ];
    $errors = [];

    $len = mb_strlen($data['nom']);
    if ($len < 2 || $len > 80) {
        $errors['nom'] = 'Saisissez un nom de 2 à 80 caractères.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 120) {
        $errors['email'] = 'Saisissez une adresse e-mail valide.';
    }
    if (!array_key_exists($data['sujet'], $subjects)) {
        $errors['sujet'] = 'Choisissez un sujet dans la liste.';
    }
    $len = mb_strlen($data['message']);
    if ($len < 15 || $len > 1500) {
        $errors['message'] = 'Le message doit contenir entre 15 et 1 500 caractères.';
    }

    return [$data, $errors];
}
