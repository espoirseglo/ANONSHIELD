<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$errors = [];
$values = ['description' => '', 'custom_category' => '', 'urgency' => 'normal', 'categories' => []];
$trackingCode = '';
$acceptedFiles = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'pdf' => 'application/pdf',
    'mp4' => 'video/mp4',
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $trackingCode = isset($_SESSION['created_tracking_code'])
        ? normalize_tracking_code((string) $_SESSION['created_tracking_code'])
        : '';
    unset($_SESSION['created_tracking_code']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        require_valid_csrf($_POST['csrf_token'] ?? null);
    } catch (RuntimeException $exception) {
        $errors[] = $exception->getMessage();
    }

    $values['description'] = trim(input_string($_POST['description'] ?? null));
    $values['custom_category'] = trim(input_string($_POST['custom_category'] ?? null));
    $values['urgency'] = input_string($_POST['urgency'] ?? null) ?: 'normal';
    $submittedCategories = $_POST['categories'] ?? [];
    if (is_array($submittedCategories)) {
        $values['categories'] = array_values(array_unique(array_filter(
            $submittedCategories,
            static fn ($key): bool => is_string($key) && isset(APP_CATEGORIES[$key])
        )));
    }

    if (!$values['categories']) {
        $errors[] = 'Sélectionnez au moins un motif.';
    }
    if (in_array('other', $values['categories'], true) && $values['custom_category'] === '') {
        $errors[] = 'Précisez le motif sélectionné « Autre ».';
    }
    if (mb_strlen($values['custom_category']) > 160) {
        $errors[] = 'Le motif personnalisé ne peut pas dépasser 160 caractères.';
    }
    if ($values['description'] === '') {
        $errors[] = 'La description des faits est obligatoire.';
    } elseif (mb_strlen($values['description']) > 20000) {
        $errors[] = 'La description ne peut pas dépasser 20 000 caractères.';
    }
    if (!isset(APP_URGENCIES[$values['urgency']])) {
        $errors[] = 'Choisissez un niveau d’urgence valide.';
        $values['urgency'] = 'normal';
    }

    $proof = $_FILES['proof'] ?? null;
    $proofData = null;
    if (is_array($proof) && (int) ($proof['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $uploadError = (int) ($proof['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError !== UPLOAD_ERR_OK) {
            $errors[] = upload_error_message($uploadError);
        } elseif ((int) ($proof['size'] ?? 0) < 1 || (int) $proof['size'] > MAX_UPLOAD_BYTES) {
            $errors[] = 'La preuve doit faire au maximum 10 Mo.';
        } elseif (!is_uploaded_file((string) ($proof['tmp_name'] ?? ''))) {
            $errors[] = 'Le fichier transmis n’est pas valide.';
        } else {
            $originalName = input_string($proof['name'] ?? null);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file((string) $proof['tmp_name']);
            if (!isset($acceptedFiles[$extension]) || $mime !== $acceptedFiles[$extension]) {
                $errors[] = 'Format refusé. Utilisez une image JPG/PNG, une vidéo MP4 ou un PDF.';
            } else {
                $proofData = [
                    'tmp_name' => (string) $proof['tmp_name'],
                    'extension' => $extension === 'jpeg' ? 'jpg' : $extension,
                    'mime' => $mime,
                    'original_name' => mb_substr(basename($originalName), 0, 255),
                ];
            }
        }
    }

    if (!$errors) {
        $storedPath = null;
        try {
            $pdo = db();
            $pdo->beginTransaction();

            $trackingCode = '';
            $existingCode = $pdo->prepare('SELECT 1 FROM complaints WHERE tracking_code = :tracking_code LIMIT 1');
            for ($attempt = 0; $attempt < 10; $attempt++) {
                $candidate = generate_tracking_code();
                $existingCode->execute(['tracking_code' => $candidate]);
                if ($existingCode->fetchColumn() === false) {
                    $trackingCode = $candidate;
                    break;
                }
            }
            if ($trackingCode === '') {
                throw new RuntimeException('Impossible de créer un code de suivi unique.');
            }

            if ($proofData !== null) {
                $storedPath = bin2hex(random_bytes(24)) . '.' . $proofData['extension'];
                if (!move_uploaded_file($proofData['tmp_name'], UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedPath)) {
                    throw new RuntimeException('Impossible d’enregistrer la pièce jointe.');
                }
            }

            $insert = $pdo->prepare(
                'INSERT INTO complaints (tracking_code, description, custom_category, urgency, proof_path, proof_original_name, proof_mime)
                 VALUES (:tracking_code, :description, :custom_category, :urgency, :proof_path, :proof_original_name, :proof_mime)'
            );
            $insert->execute([
                'tracking_code' => $trackingCode,
                'description' => $values['description'],
                'custom_category' => in_array('other', $values['categories'], true) ? $values['custom_category'] : null,
                'urgency' => $values['urgency'],
                'proof_path' => $storedPath,
                'proof_original_name' => $proofData['original_name'] ?? null,
                'proof_mime' => $proofData['mime'] ?? null,
            ]);
            $complaintId = (int) $pdo->lastInsertId();
            $categoryInsert = $pdo->prepare(
                'INSERT INTO complaint_categories (complaint_id, category_key) VALUES (:complaint_id, :category_key)'
            );
            foreach ($values['categories'] as $category) {
                $categoryInsert->execute(['complaint_id' => $complaintId, 'category_key' => $category]);
            }
            $pdo->commit();
            $values = ['description' => '', 'custom_category' => '', 'urgency' => 'normal', 'categories' => []];
            $_SESSION['created_tracking_code'] = $trackingCode;
            redirect(app_url('/deposer.php'));
        } catch (PDOException $exception) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($storedPath !== null && is_file(UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedPath)) {
                unlink(UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedPath);
            }
            error_log('AnonShield database error while creating complaint: ' . $exception->getMessage());
            $errors[] = 'Le signalement n’a pas pu être enregistré. Réessayez dans quelques instants.';
            $trackingCode = '';
        } catch (RuntimeException $exception) {
            if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($storedPath !== null && is_file(UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedPath)) {
                unlink(UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedPath);
            }
            error_log('AnonShield file storage error: ' . $exception->getMessage());
            $errors[] = 'Le signalement n’a pas pu être enregistré. Vérifiez le stockage et réessayez.';
            $trackingCode = '';
        }
    }
}

$pageTitle = 'Déposer un signalement — AnonShield';
$currentPage = 'report';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Déposer en toute confidentialité</span><h1>Votre signalement</h1><p>Décrivez les faits aussi précisément que possible. Ne saisissez pas d’informations personnelles si elles ne sont pas nécessaires.</p></div></section>
<section class="section form-section">
    <div class="container form-layout">
        <div class="form-main">
            <?php if ($trackingCode !== ''): ?>
                <div class="success-panel">
                    <span class="success-icon" aria-hidden="true">✓</span>
                    <h2>Votre signalement a été reçu</h2>
                    <p>Conservez ce code : il est nécessaire pour retrouver votre dossier et échanger avec l’équipe. Il ne peut pas être récupéré si vous le perdez.</p>
                    <div class="tracking-code" id="tracking-code"><?= e($trackingCode) ?></div>
                    <button class="button button-primary" type="button" data-copy-code>Copier le code</button>
                    <a class="button button-secondary" href="<?= e(app_url('/suivi.php')) ?>">Accéder au suivi</a>
                    <p class="copy-feedback" aria-live="polite"></p>
                </div>
            <?php else: ?>
                <?php if ($errors): ?>
                    <div class="alert alert-error" role="alert"><strong>Vérifiez les éléments suivants :</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form class="form-card" method="post" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <fieldset class="field-group">
                        <legend>Motif(s) du signalement <span class="required">*</span></legend>
                        <p class="field-hint">Vous pouvez sélectionner plusieurs motifs.</p>
                        <div class="category-grid">
                            <?php foreach (APP_CATEGORIES as $key => $label): ?>
                                <label class="category-option">
                                    <input type="checkbox" name="categories[]" value="<?= e($key) ?>" <?= in_array($key, $values['categories'], true) ? 'checked' : '' ?>>
                                    <span class="checkbox-mark" aria-hidden="true"></span><span><?= e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <div class="field conditional-field" data-other-field <?= in_array('other', $values['categories'], true) ? '' : 'hidden' ?>>
                        <label for="custom_category">Précisez le motif « Autre » <span class="required">*</span></label>
                        <input id="custom_category" name="custom_category" type="text" maxlength="160" value="<?= e($values['custom_category']) ?>" data-other-input>
                    </div>
                    <div class="field">
                        <label for="description">Description des faits <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="8" maxlength="20000" required placeholder="Que s’est-il passé ? Où et quand ?"><?= e($values['description']) ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="urgency">Niveau d’urgence</label>
                            <select id="urgency" name="urgency"><?php foreach (APP_URGENCIES as $key => $label): ?><option value="<?= e($key) ?>" <?= $values['urgency'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
                        </div>
                        <div class="field">
                            <label for="proof">Pièce jointe (facultatif)</label>
                            <input id="proof" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf,.mp4,image/jpeg,image/png,application/pdf,video/mp4">
                            <span class="field-hint">JPG, PNG, MP4 ou PDF · 10 Mo maximum</span>
                        </div>
                    </div>
                    <div class="privacy-callout"><strong>Avant d’envoyer</strong><span>Votre code de suivi s’affichera une seule fois après l’envoi. Enregistrez-le dans un endroit sûr.</span></div>
                    <button class="button button-primary button-wide" type="submit">Envoyer le signalement <span aria-hidden="true">→</span></button>
                </form>
            <?php endif; ?>
        </div>
        <aside class="form-aside"><div class="aside-card"><span class="aside-icon">◇</span><h2>Gardez votre code privé</h2><p>Ce code permet à toute personne qui le détient de consulter le dossier et de participer aux échanges.</p></div><div class="aside-card aside-soft"><h3>À savoir</h3><p>Les signalements ne sont pas surveillés en continu. En cas de danger immédiat, contactez les services d’urgence compétents.</p></div></aside>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
