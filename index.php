<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'AnonShield — signaler en toute confidentialité';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero hero-home">
    <img class="hero-background" src="<?= e(app_url('/assets/images/cyber-shield.svg')) ?>" alt="" aria-hidden="true">
    <div class="container hero-centered">
        <div class="hero-copy">
            <h1>Votre parole peut <span>faire la différence.</span></h1>
            <p>Signalez des faits préoccupants sans créer de compte. Grâce à votre code confidentiel, vous pourrez retrouver votre dossier et échanger avec l’équipe.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="<?= e(app_url('/deposer.php')) ?>">Déposer un signalement <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a class="button button-secondary" href="<?= e(app_url('/suivi.php')) ?>">Suivre mon dossier</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Une démarche à votre rythme</span>
            <h2>Un espace pensé pour vous accompagner</h2>
            <p>Transmettez les informations utiles, puis gardez la main sur le suivi de votre dossier.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-icon"><i class="fa-solid fa-user-secret" aria-hidden="true"></i></span><h3>Sans inscription</h3><p>Aucun compte ni profil personnel à créer pour déposer ou consulter un dossier.</p></article>
            <article class="feature-card"><span class="feature-icon"><i class="fa-solid fa-key" aria-hidden="true"></i></span><h3>Un code pour le suivi</h3><p>Votre code confidentiel vous permet de retrouver votre dossier. Conservez-le en lieu sûr.</p></article>
            <article class="feature-card"><span class="feature-icon"><i class="fa-solid fa-comments" aria-hidden="true"></i></span><h3>Des échanges possibles</h3><p>Consultez les réponses de l’équipe et partagez des précisions depuis votre espace de suivi.</p></article>
        </div>
    </div>
</section>

<section class="section reporting-section" id="how-it-works">
    <div class="container">
        <div class="section-heading section-heading-left">
            <span class="eyebrow">Comment faire un signalement ?</span>
            <h2>3 étapes pour transmettre et suivre votre dossier</h2>
        </div>
        <div class="steps-layout">
            <ol class="steps-list">
                <li class="step-item">
                    <span class="step-number">1</span>
                    <div><h3>Décrivez les faits</h3><p>Choisissez un motif, racontez ce qui s’est passé et ajoutez un document utile si vous en avez un.</p></div>
                </li>
                <li class="step-item">
                    <span class="step-number">2</span>
                    <div><h3>Conservez votre code</h3><p>Après l’envoi, un code confidentiel vous est remis. Gardez-le : il permet d’accéder à votre dossier.</p></div>
                </li>
                <li class="step-item">
                    <span class="step-number">3</span>
                    <div><h3>Suivez les réponses</h3><p>Revenez avec votre code pour consulter les mises à jour et échanger avec l’équipe.</p></div>
                </li>
            </ol>
            <div class="steps-showcase">
                <div class="step-preview-grid" aria-label="Aperçu des trois étapes">
                    <article class="step-preview preview-report">
                        <div class="preview-app-header">
                            <span class="preview-brand-mark"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                            <strong>Votre signalement</strong>
                        </div>
                        <div class="preview-form-field">
                            <strong class="preview-field-label">Motif(s) du signalement</strong>
                            <div class="preview-options">
                                <span class="preview-option"><i class="fa-solid fa-check" aria-hidden="true"></i> Harcèlement</span>
                                <span class="preview-option">Fraude financière</span>
                            </div>
                        </div>
                        <div class="preview-form-field">
                            <strong class="preview-field-label">Description des faits</strong>
                            <div class="preview-lines" aria-hidden="true"><i></i><i></i><i></i></div>
                        </div>
                        <span class="preview-submit">Envoyer le signalement <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </article>
                    <article class="step-preview preview-confirmation">
                        <span class="preview-confirm-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                        <span class="preview-label">CONFIRMATION</span>
                        <strong class="preview-title">Votre signalement a été reçu</strong>
                        <p class="preview-copy">Conservez ce code pour retrouver votre dossier.</p>
                        <span class="preview-code">AS-2026-••••</span>
                        <span class="preview-copy-button"><i class="fa-solid fa-copy" aria-hidden="true"></i> Copier le code</span>
                    </article>
                    <article class="step-preview preview-follow">
                        <div class="preview-case-heading">
                            <div><span class="preview-label">DOSSIER</span><strong>AS-2026-••••</strong></div>
                            <span class="preview-status">Reçue</span>
                        </div>
                        <div class="preview-case-track" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                        <div class="preview-chat-message">
                            <strong>Équipe AnonShield</strong>
                            <p>Votre signalement est en cours d’analyse.</p>
                        </div>
                        <span class="preview-reply"><i class="fa-solid fa-message" aria-hidden="true"></i> Écrire un message…</span>
                    </article>
                </div>
                <figure class="team-photo">
                    <img src="<?= e(app_url('/assets/images/team-review.jpg')) ?>" alt="Des collègues consultent ensemble un ordinateur">
                    <figcaption>
                        <span class="caption-icon" aria-hidden="true"><i class="fa-solid fa-people-group"></i></span>
                        <span><strong>Un suivi par l’équipe</strong><small>Vos messages et les réponses sont réunis dans votre dossier.</small></span>
                    </figcaption>
                    <a class="photo-credit" href="https://www.pexels.com/photo/coworkers-looking-at-a-laptop-together-7693685/" target="_blank" rel="noopener noreferrer">Photo : Yan Krukau / Pexels</a>
                </figure>
            </div>
        </div>
        <div class="center-action"><a class="button button-primary" href="<?= e(app_url('/deposer.php')) ?>">Commencer un signalement <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
