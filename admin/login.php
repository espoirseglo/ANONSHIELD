<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_admin()) {
    redirect(app_url('/admin/dashboard.php'));
}

$error = '';
$isConfigured = false;
$databaseReady = true;
$setupKeyReady = ADMIN_SETUP_KEY !== '' && strlen(ADMIN_SETUP_KEY) >= 32;
$adminHash = null;

try {
    $credentialQuery = db()->prepare('SELECT password_hash FROM admin_credentials WHERE id = :id LIMIT 1');
    $credentialQuery->execute(['id' => 1]);
    $adminHash = $credentialQuery->fetchColumn();
    $isConfigured = is_string($adminHash) && $adminHash !== '';
} catch (PDOException $exception) {
    error_log('AnonShield admin credential lookup failed: ' . $exception->getMessage());
    $databaseReady = false;
    $error = 'La base de données doit être mise à jour. Réimportez le schéma database.sql.';
}

if ($databaseReady && !$isConfigured && !$setupKeyReady) {
    $error = 'La première configuration doit être activée par l’administrateur du serveur.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $databaseReady) {
    try {
        require_valid_csrf($_POST['csrf_token'] ?? null);
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }

    $now = time();
    $attempts = $_SESSION['admin_login_attempts'] ?? ['count' => 0, 'started' => $now];
    if ($now - (int) $attempts['started'] > 900) {
        $attempts = ['count' => 0, 'started' => $now];
    }

    if ($error === '' && (int) $attempts['count'] >= 5) {
        $error = 'Trop de tentatives. Réessayez dans 15 minutes.';
    } elseif ($error === '' && !$isConfigured) {
        $setupKey = input_string($_POST['setup_key'] ?? null);
        $password = input_string($_POST['password'] ?? null);
        $confirmation = input_string($_POST['password_confirmation'] ?? null);

        if (!$setupKeyReady || !hash_equals(ADMIN_SETUP_KEY, $setupKey)) {
            $error = 'La clé de première configuration est incorrecte.';
        } elseif (mb_strlen($password) < 12) {
            $error = 'Choisissez un mot de passe d’au moins 12 caractères.';
        } elseif ($password !== $confirmation) {
            $error = 'Les deux mots de passe ne correspondent pas.';
        } else {
            try {
                $insert = db()->prepare(
                    'INSERT INTO admin_credentials (id, password_hash) VALUES (:id, :password_hash)'
                );
                $insert->execute([
                    'id' => 1,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                session_regenerate_id(true);
                $_SESSION['admin_authenticated'] = true;
                unset($_SESSION['admin_login_attempts']);
                redirect(app_url('/admin/dashboard.php'));
            } catch (PDOException $exception) {
                if ((string) $exception->getCode() === '23000') {
                    $error = 'Le compte administrateur vient d’être configuré. Connectez-vous avec votre mot de passe.';
                    $isConfigured = true;
                } else {
                    error_log('AnonShield admin credential setup failed: ' . $exception->getMessage());
                    $error = 'La configuration du compte administrateur a échoué.';
                }
            }
        }

        if ($error !== '') {
            $attempts['count'] = (int) $attempts['count'] + 1;
            $attempts['started'] = (int) $attempts['started'] ?: $now;
            $_SESSION['admin_login_attempts'] = $attempts;
        }
    } elseif ($error === '' && $isConfigured) {
        $password = input_string($_POST['password'] ?? null);
        if ($password !== '' && password_verify($password, (string) $adminHash)) {
            session_regenerate_id(true);
            $_SESSION['admin_authenticated'] = true;
            unset($_SESSION['admin_login_attempts']);
            redirect(app_url('/admin/dashboard.php'));
        }
        $attempts['count'] = (int) $attempts['count'] + 1;
        $attempts['started'] = (int) $attempts['started'] ?: $now;
        $_SESSION['admin_login_attempts'] = $attempts;
        $error = 'Code d’accès incorrect.';
    }
}

$pageTitle = 'Administration — Connexion';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Espace réservé</span><h1>Administration</h1><p>Connectez-vous pour traiter les signalements.</p></div></section>
<section class="section"><div class="container">
    <div class="admin-login-card">
        <div class="lookup-icon" aria-hidden="true">⌑</div>
        <h2><?= $isConfigured ? 'Connexion administrateur' : 'Créer le compte administrateur' ?></h2>
        <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <?php if ($databaseReady && ($isConfigured || $setupKeyReady)): ?>
        <form method="post" class="lookup-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if (!$isConfigured): ?>
                <p class="field-hint">Créez le mot de passe qui servira pour vos prochaines connexions.</p>
                <label for="setup_key">Clé de première configuration</label>
                <input id="setup_key" name="setup_key" type="password" required autocomplete="off">
            <?php endif; ?>
            <label for="password"><?= $isConfigured ? 'Mot de passe administrateur' : 'Choisir un mot de passe (12 caractères minimum)' ?></label>
            <input id="password" name="password" type="password" required minlength="<?= $isConfigured ? '1' : '12' ?>" autocomplete="<?= $isConfigured ? 'current-password' : 'new-password' ?>">
            <?php if (!$isConfigured): ?>
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="12" autocomplete="new-password">
            <?php endif; ?>
            <button class="button button-primary button-wide" type="submit"><?= $isConfigured ? 'Se connecter' : 'Enregistrer et ouvrir ma session' ?></button>
        </form>
        <?php endif; ?>
    </div>
</div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
