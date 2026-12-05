<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

/* Exercice 11 : PDO / MySQL — lecture, filtrage, pagination, mise à jour et suppression */
$subjects = require __DIR__ . '/../data/subjects.php';
$pdo      = db();

// Actions POST (marquer comme lu / supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_check($_POST['csrf'] ?? null)) {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id !== false && $id !== null) {
            switch ($_POST['action'] ?? '') {
                case 'read':
                    $pdo->prepare('UPDATE messages SET lu = 1 WHERE id = :id')->execute([':id' => $id]);
                    flash('success', 'Message marqué comme lu.');
                    break;
                case 'delete':
                    $pdo->prepare('DELETE FROM messages WHERE id = :id')->execute([':id' => $id]);
                    flash('success', 'Message supprimé.');
                    break;
            }
        }
    }
    redirect('index.php?' . http_build_query(array_filter([
        'sujet' => $_POST['sujet'] ?? '',
        'page'  => $_POST['page'] ?? '',
    ])));
}

// Filtre + pagination (GET)
$sujet   = (string) ($_GET['sujet'] ?? '');
$sujet   = array_key_exists($sujet, $subjects) ? $sujet : '';
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = $sujet !== '' ? 'WHERE sujet = :sujet' : '';
$count  = $pdo->prepare("SELECT COUNT(*) FROM messages $where");
if ($sujet !== '') { $count->bindValue(':sujet', $sujet); }
$count->execute();
$total  = (int) $count->fetchColumn();
$pages  = max(1, (int) ceil($total / $perPage));
$page   = min($page, $pages);

$stmt = $pdo->prepare("SELECT * FROM messages $where ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset");
if ($sujet !== '') { $stmt->bindValue(':sujet', $sujet); }
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll();

$unread      = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE lu = 0')->fetchColumn();
$subscribers = (int) $pdo->query('SELECT COUNT(*) FROM subscribers')->fetchColumn();
$flash       = flash_pull();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= e(cookie_get('nexora_theme', '')) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration — Nexora</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body class="admin-body">
  <div class="container admin">
    <header class="admin-head">
      <h1 class="admin-title">Messages reçus</h1>
      <div class="admin-user">
        <span>Connecté : <strong><?= e($_SESSION['admin_name'] ?? '') ?></strong></span>
        <a class="btn btn-outline" href="../index.php">Voir le site</a>
        <form method="post" action="logout.php">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn btn-primary" type="submit">Déconnexion</button>
        </form>
      </div>
    </header>

    <ul class="stats admin-stats">
      <li><strong><?= $total ?></strong><span>Message(s) <?= $sujet !== '' ? 'filtrés' : 'au total' ?></span></li>
      <li><strong><?= $unread ?></strong><span>Non lu(s)</span></li>
      <li><strong><?= $subscribers ?></strong><span>Abonné(s) newsletter</span></li>
    </ul>

    <?php if ($flash): ?><div class="form-feedback <?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>

    <form method="get" class="admin-filter">
      <label for="f-sujet">Filtrer par sujet</label>
      <select id="f-sujet" name="sujet" onchange="this.form.submit()">
        <option value="">Tous</option>
        <?php foreach ($subjects as $key => $label): ?>
        <option value="<?= e($key) ?>"<?= $key === $sujet ? ' selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <noscript><button type="submit" class="btn btn-outline">Filtrer</button></noscript>
    </form>

    <?php if ($messages === []): ?>
      <p class="admin-empty">Aucun message pour le moment.</p>
    <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Date</th><th>Nom</th><th>E-mail</th><th>Sujet</th><th>Message</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
          <tr class="<?= $m['lu'] ? '' : 'unread' ?>">
            <td><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></td>
            <td><?= e($m['nom']) ?></td>
            <td><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></td>
            <td><?= e($subjects[$m['sujet']] ?? $m['sujet']) ?></td>
            <td class="admin-msg"><?= nl2br(e($m['message'])) ?></td>
            <td class="admin-actions">
              <?php foreach ([['read', 'Lu', !$m['lu']], ['delete', 'Supprimer', true]] as [$action, $label, $show]): if (!$show) continue; ?>
              <form method="post" action="index.php"<?= $action === 'delete' ? ' onsubmit="return confirm(\'Supprimer ce message ?\')"' : '' ?>>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                <input type="hidden" name="action" value="<?= $action ?>">
                <input type="hidden" name="sujet" value="<?= e($sujet) ?>">
                <input type="hidden" name="page" value="<?= $page ?>">
                <button type="submit" class="admin-btn"><?= $label ?></button>
              </form>
              <?php endforeach; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($pages > 1): ?>
    <nav class="admin-pager" aria-label="Pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?<?= e(http_build_query(array_filter(['sujet' => $sujet, 'page' => $i]))) ?>"<?= $i === $page ? ' aria-current="page" class="current"' : '' ?>><?= $i ?></a>
      <?php endfor; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
