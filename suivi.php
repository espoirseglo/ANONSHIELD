<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$error = '';
$complaint = null;
$messages = [];
$code = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && (($_GET['action'] ?? '') === 'leave')) {
    unset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code'], $_SESSION['follow_access_once']);
    redirect(app_url('/suivi.php'));
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code'], $_SESSION['follow_access_once']);

    try {
        require_valid_csrf($_POST['csrf_token'] ?? null);
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }

    $code = normalize_tracking_code(input_string($_POST['tracking_code'] ?? null));
    if ($error === '' && !validate_tracking_code($code)) {
        $error = 'Saisissez un code de suivi valide.';
    }
    if ($error === '') {
        try {
            $query = db()->prepare('SELECT * FROM complaints WHERE tracking_code = :tracking_code LIMIT 1');
            $query->execute(['tracking_code' => $code]);
            $complaint = $query->fetch() ?: null;
            if ($complaint === null) {
                $error = 'Aucun dossier ne correspond à ce code.';
            } else {
                $_SESSION['viewed_complaint_id'] = (int) $complaint['id'];
                $_SESSION['viewed_tracking_code'] = $code;
                $_SESSION['follow_access_once'] = true;
                redirect(app_url('/suivi.php'));
            }
        } catch (PDOException $exception) {
            error_log('AnonShield database error while looking up complaint: ' . $exception->getMessage());
            $error = 'Le dossier ne peut pas être consulté pour le moment.';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $allowRedirectedLookup = !empty($_SESSION['follow_access_once']);
    unset($_SESSION['follow_access_once']);

    if (!$allowRedirectedLookup) {
        unset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code']);
    }

    if (
        $allowRedirectedLookup
        && isset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code'])
        && validate_tracking_code((string) $_SESSION['viewed_tracking_code'])
    ) {
        try {
            $query = db()->prepare(
                'SELECT * FROM complaints WHERE id = :id AND tracking_code = :tracking_code LIMIT 1'
            );
            $query->execute([
                'id' => (int) $_SESSION['viewed_complaint_id'],
                'tracking_code' => (string) $_SESSION['viewed_tracking_code'],
            ]);
            $complaint = $query->fetch() ?: null;
            if ($complaint !== null) {
                $code = (string) $complaint['tracking_code'];
                $messageQuery = db()->prepare(
                    'SELECT sender, body, created_at FROM messages WHERE complaint_id = :complaint_id ORDER BY created_at, id'
                );
                $messageQuery->execute(['complaint_id' => (int) $complaint['id']]);
                $messages = $messageQuery->fetchAll();
            } else {
                unset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code']);
            }
        } catch (PDOException $exception) {
            error_log('AnonShield database error while loading complaint: ' . $exception->getMessage());
            $error = 'Le dossier ne peut pas être consulté pour le moment.';
        }
    }
}

$pageTitle = 'Suivre un signalement — AnonShield';
$currentPage = 'follow';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Votre espace confidentiel</span><h1>Suivre un signalement</h1><p>Utilisez le code remis après le dépôt. La possession du code donne accès au dossier.</p></div></section>
<section class="section follow-section"><div class="container">
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($complaint !== null): ?>
        <?php $categories = complaint_categories(db(), (int) $complaint['id']); ?>
        <div class="case-header">
            <div><span class="eyebrow">Dossier confidentiel</span><h2><?= e($code) ?></h2><p>Déposé le <?= e(date('d/m/Y à H:i', strtotime((string) $complaint['created_at']))) ?></p></div>
            <span class="status-badge status-<?= e($complaint['status']) ?>"><?= e(status_label((string) $complaint['status'])) ?></span>
        </div>
        <div class="case-grid">
            <section class="case-card">
                <h3>État du dossier</h3>
                <div class="status-track"><?php foreach (APP_STATUSES as $key => $label): ?><div class="status-step <?= array_search($complaint['status'], array_keys(APP_STATUSES), true) >= array_search($key, array_keys(APP_STATUSES), true) ? 'is-past' : '' ?>"><span></span><small><?= e($label) ?></small></div><?php endforeach; ?></div>
                <dl class="case-details">
                    <div><dt>Motif(s)</dt><dd><?php foreach ($categories as $category): ?><span class="tag"><?= e(APP_CATEGORIES[$category] ?? $category) ?></span><?php endforeach; ?><?php if (!empty($complaint['custom_category'])): ?><span class="tag"><?= e($complaint['custom_category']) ?></span><?php endif; ?></dd></div>
                    <div><dt>Urgence</dt><dd><?= e(APP_URGENCIES[$complaint['urgency']] ?? 'Inconnue') ?></dd></div>
                    <div><dt>Description</dt><dd class="preserve-lines"><?= e($complaint['description']) ?></dd></div>
                    <?php if ($complaint['proof_path'] !== null): ?>
                    <div><dt>Pièce jointe</dt><dd>
                        <a class="proof-link" href="<?= e(app_url('/preuve.php?id=' . (int) $complaint['id'])) ?>" target="_blank" rel="noopener noreferrer"><?= e($complaint['proof_original_name'] ?: 'Consulter la pièce jointe') ?></a>
                        <?php if ($complaint['proof_mime'] === 'video/mp4'): ?><video class="proof-video" controls preload="metadata"><source src="<?= e(app_url('/preuve.php?id=' . (int) $complaint['id'])) ?>" type="video/mp4">Votre navigateur ne prend pas en charge la vidéo.</video><?php endif; ?>
                    </dd></div>
                    <?php endif; ?>
                </dl>
            </section>
            <section class="case-card chat-card" data-chat
                data-chat-url="<?= e(app_url('/api/chat_handler.php')) ?>"
                data-tracking-code="<?= e($code) ?>"
                data-csrf-token="<?= e(csrf_token()) ?>"
                data-chat-interval="7000">
                <div class="chat-heading"><div><h3>Échanges</h3><p>Les réponses apparaissent ici automatiquement.</p></div><span class="live-indicator">Suivi actif</span></div>
                <div class="chat-messages" data-chat-messages aria-live="polite">
                    <?php if (!$messages): ?><p class="chat-empty">Aucun échange pour le moment. Vous pouvez ajouter une précision ci-dessous.</p><?php endif; ?>
                    <?php foreach ($messages as $message): ?>
                        <article class="chat-message <?= $message['sender'] === 'reporter' ? 'message-reporter' : 'message-admin' ?>">
                            <span class="message-sender"><?= $message['sender'] === 'reporter' ? 'Vous' : 'Équipe AnonShield' ?></span>
                            <p><?= e($message['body']) ?></p>
                            <time datetime="<?= e(date(DATE_ATOM, strtotime((string) $message['created_at']))) ?>"><?= e(date('d/m/Y H:i', strtotime((string) $message['created_at']))) ?></time>
                        </article>
                    <?php endforeach; ?>
                </div>
                <form class="chat-form" data-chat-form>
                    <label class="sr-only" for="chat-body">Votre message</label>
                    <textarea id="chat-body" name="body" rows="3" maxlength="5000" required placeholder="Écrire un message…"></textarea>
                    <button class="button button-primary" type="submit">Envoyer</button>
                    <p class="form-feedback" data-chat-feedback aria-live="polite"></p>
                </form>
            </section>
        </div>
        <div class="follow-actions"><a class="button button-secondary" href="<?= e(app_url('/suivi.php?action=leave')) ?>">Changer de dossier</a><p>Ne partagez pas votre code avec une personne non autorisée.</p></div>
    <?php else: ?>
        <div class="lookup-card">
            <div class="lookup-icon" aria-hidden="true">⌕</div>
            <h2>Retrouver votre dossier</h2>
            <p>Entrez le code de suivi que vous avez reçu lors de votre signalement.</p>
            <form method="post" class="lookup-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label for="tracking_code">Code de suivi</label>
                <input id="tracking_code" name="tracking_code" type="text" required autocomplete="off" placeholder="AS-2026-…" value="<?= e($_POST['tracking_code'] ?? '') ?>" data-tracking-input>
                <button class="button button-primary button-wide" type="submit">Consulter le dossier</button>
            </form>
        </div>
    <?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
