<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$complaintId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$error = '';
$notice = '';
if (!$complaintId || $complaintId < 1) {
    http_response_code(404);
    exit('Dossier introuvable.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        require_valid_csrf($_POST['csrf_token'] ?? null);
        $pdo = db();
        $action = input_string($_POST['action'] ?? null);
        if ($action === 'status') {
            $status = input_string($_POST['status'] ?? null);
            if (!isset(APP_STATUSES[$status])) {
                throw new RuntimeException('Choisissez un état valide.');
            }
            $update = $pdo->prepare('UPDATE complaints SET status = :status WHERE id = :id');
            $update->execute(['status' => $status, 'id' => $complaintId]);
            $notice = 'L’état du dossier a été mis à jour.';
        } elseif ($action === 'reply') {
            $body = trim(input_string($_POST['body'] ?? null));
            if ($body === '' || mb_strlen($body) > 5000) {
                throw new RuntimeException('La réponse est obligatoire et ne peut pas dépasser 5 000 caractères.');
            }
            $insert = $pdo->prepare(
                'INSERT INTO messages (complaint_id, sender, body) VALUES (:complaint_id, :sender, :body)'
            );
            $insert->execute(['complaint_id' => $complaintId, 'sender' => 'admin', 'body' => $body]);
            $notice = 'Votre réponse a été envoyée.';
        } else {
            throw new RuntimeException('Action invalide.');
        }
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        error_log('AnonShield admin database error: ' . $exception->getMessage());
        $error = 'La modification n’a pas pu être enregistrée.';
    }
}

$query = db()->prepare('SELECT * FROM complaints WHERE id = :id LIMIT 1');
$query->execute(['id' => $complaintId]);
$complaint = $query->fetch();
if (!$complaint) {
    http_response_code(404);
    exit('Dossier introuvable.');
}
$categories = complaint_categories(db(), $complaintId);
$messageQuery = db()->prepare(
    'SELECT sender, body, created_at FROM messages WHERE complaint_id = :complaint_id ORDER BY created_at, id'
);
$messageQuery->execute(['complaint_id' => $complaintId]);
$messages = $messageQuery->fetchAll();

$pageTitle = 'Dossier ' . $complaint['tracking_code'] . ' — AnonShield';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container admin-title-row"><div><a class="back-link" href="<?= e(app_url('/admin/dashboard.php')) ?>">← Tableau de bord</a><h1><?= e($complaint['tracking_code']) ?></h1><p>Créé le <?= e(date('d/m/Y à H:i', strtotime((string) $complaint['created_at']))) ?></p></div><span class="status-badge status-<?= e($complaint['status']) ?>"><?= e(status_label((string) $complaint['status'])) ?></span></div></section>
<section class="section admin-section"><div class="container">
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($notice !== ''): ?><div class="alert alert-success" role="status"><?= e($notice) ?></div><?php endif; ?>
    <div class="case-grid">
        <section class="case-card">
            <h2>Détails du signalement</h2>
            <dl class="case-details">
                <div><dt>Motif(s)</dt><dd><?php foreach ($categories as $category): ?><span class="tag"><?= e(APP_CATEGORIES[$category] ?? $category) ?></span><?php endforeach; ?><?php if (!empty($complaint['custom_category'])): ?><span class="tag"><?= e($complaint['custom_category']) ?></span><?php endif; ?></dd></div>
                <div><dt>Urgence</dt><dd><?= e(APP_URGENCIES[$complaint['urgency']] ?? 'Inconnue') ?></dd></div>
                <div><dt>Description</dt><dd class="preserve-lines"><?= e($complaint['description']) ?></dd></div>
                <?php if ($complaint['proof_path'] !== null): ?><div><dt>Pièce jointe</dt><dd><a class="proof-link" href="<?= e(app_url('/preuve.php?id=' . $complaintId)) ?>" target="_blank" rel="noopener noreferrer"><?= e($complaint['proof_original_name'] ?: 'Consulter la pièce jointe') ?></a><?php if ($complaint['proof_mime'] === 'video/mp4'): ?><video class="proof-video" controls preload="metadata"><source src="<?= e(app_url('/preuve.php?id=' . $complaintId)) ?>" type="video/mp4"></video><?php endif; ?></dd></div><?php endif; ?>
            </dl>
            <form method="post" class="status-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="status">
                <label for="status">Mettre à jour l’état</label><div class="status-update-row"><select id="status" name="status"><?php foreach (APP_STATUSES as $key => $label): ?><option value="<?= e($key) ?>" <?= $complaint['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><button class="button button-primary" type="submit">Enregistrer</button></div>
            </form>
        </section>
        <section class="case-card">
            <h2>Historique des échanges</h2>
            <div class="admin-chat-history">
                <?php if (!$messages): ?><p class="chat-empty">Aucun message pour le moment.</p><?php endif; ?>
                <?php foreach ($messages as $message): ?><article class="chat-message <?= $message['sender'] === 'admin' ? 'message-admin' : 'message-reporter' ?>"><span class="message-sender"><?= $message['sender'] === 'admin' ? 'Administration' : 'Signalant' ?></span><p><?= e($message['body']) ?></p><time><?= e(date('d/m/Y H:i', strtotime((string) $message['created_at']))) ?></time></article><?php endforeach; ?>
            </div>
            <form method="post" class="chat-form admin-reply-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="reply">
                <label for="reply">Répondre au signalant</label><textarea id="reply" name="body" rows="4" maxlength="5000" required placeholder="Votre réponse…"></textarea>
                <button class="button button-primary" type="submit">Envoyer la réponse</button>
            </form>
        </section>
    </div>
</div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
