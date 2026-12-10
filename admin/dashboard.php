<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$status = input_string($_GET['status'] ?? null);
$urgency = input_string($_GET['urgency'] ?? null);
$conditions = [];
$parameters = [];
if ($status !== '' && isset(APP_STATUSES[$status])) {
    $conditions[] = 'c.status = :status';
    $parameters['status'] = $status;
}
if ($urgency !== '' && isset(APP_URGENCIES[$urgency])) {
    $conditions[] = 'c.urgency = :urgency';
    $parameters['urgency'] = $urgency;
}
$sql = 'SELECT c.id, c.tracking_code, c.urgency, c.status, c.created_at, c.proof_path,
               (SELECT COUNT(*) FROM messages m WHERE m.complaint_id = c.id) AS message_count
        FROM complaints c';
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY c.created_at DESC LIMIT 300';
$query = db()->prepare($sql);
$query->execute($parameters);
$complaints = $query->fetchAll();

$countQuery = db()->prepare('SELECT status, COUNT(*) AS total FROM complaints GROUP BY status');
$countQuery->execute();
$counts = array_column($countQuery->fetchAll(), 'total', 'status');

$pageTitle = 'Tableau de bord — AnonShield';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container admin-title-row"><div><span class="eyebrow">Espace administration</span><h1>Tableau de bord</h1><p>Les codes de suivi donnent accès aux dossiers. Limitez leur consultation aux personnes autorisées.</p></div><form method="post" action="<?= e(app_url('/admin/logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="button button-secondary" type="submit">Déconnexion</button></form></div></section>
<section class="section admin-section"><div class="container">
    <div class="stats-grid"><?php foreach (APP_STATUSES as $key => $label): ?><div class="stat-card"><span><?= e($label) ?></span><strong><?= e($counts[$key] ?? 0) ?></strong></div><?php endforeach; ?></div>
    <form class="filter-bar" method="get">
        <div class="field"><label for="status-filter">État</label><select id="status-filter" name="status"><option value="">Tous les états</option><?php foreach (APP_STATUSES as $key => $label): ?><option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="urgency-filter">Urgence</label><select id="urgency-filter" name="urgency"><option value="">Toutes les urgences</option><?php foreach (APP_URGENCIES as $key => $label): ?><option value="<?= e($key) ?>" <?= $urgency === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
        <button class="button button-primary" type="submit">Filtrer</button><a class="button button-secondary" href="<?= e(app_url('/admin/dashboard.php')) ?>">Effacer</a>
    </form>
    <div class="table-wrap">
        <table class="admin-table"><thead><tr><th>Code dossier</th><th>Créé le</th><th>État</th><th>Urgence</th><th>Pièce</th><th>Échanges</th><th></th></tr></thead><tbody>
        <?php if (!$complaints): ?><tr><td colspan="7" class="empty-cell">Aucun signalement ne correspond à ces filtres.</td></tr><?php endif; ?>
        <?php foreach ($complaints as $item): ?><tr>
            <td><strong><?= e($item['tracking_code']) ?></strong></td>
            <td><?= e(date('d/m/Y H:i', strtotime((string) $item['created_at']))) ?></td>
            <td><span class="status-badge status-<?= e($item['status']) ?>"><?= e(status_label((string) $item['status'])) ?></span></td>
            <td><span class="urgency urgency-<?= e($item['urgency']) ?>"><?= e(APP_URGENCIES[$item['urgency']] ?? 'Inconnue') ?></span></td>
            <td><?= $item['proof_path'] ? 'Oui' : 'Non' ?></td><td><?= e($item['message_count']) ?></td>
            <td><a class="table-link" href="<?= e(app_url('/admin/dossier.php?id=' . (int) $item['id'])) ?>">Ouvrir →</a></td>
        </tr><?php endforeach; ?>
        </tbody></table>
    </div>
    <p class="field-hint">Les 300 signalements les plus récents sont affichés.</p>
</div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
