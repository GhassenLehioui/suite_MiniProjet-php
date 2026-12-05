<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

/**
 * Exercice 8 : cookies — enregistre les préférences (thème, fermeture de la fenêtre CTA).
 * Appelé en JavaScript (fetch) avec le jeton CSRF de la session.
 */
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check($_POST['csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}

$saved = [];

if (isset($_POST['theme']) && in_array($_POST['theme'], ['light', 'dark'], true)) {
    cookie_set('nexora_theme', $_POST['theme']);
    $saved['theme'] = $_POST['theme'];
}

if (($_POST['cta'] ?? '') === 'dismissed') {
    cookie_set('nexora_cta', '1', 60 * 60 * 24 * 30);
    $saved['cta'] = true;
}

echo json_encode(['ok' => true, 'saved' => $saved]);
