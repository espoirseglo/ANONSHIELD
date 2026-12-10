<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'FAQ — AnonShield';
$currentPage = '';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Besoin d’aide ?</span>
        <h1>Questions fréquentes</h1>
        <p>Les réponses utiles pour déposer un signalement et garder le contrôle de son suivi.</p>
    </div>
</section>
<section class="section page-content">
    <div class="container faq-content">
        <div class="faq-list">
            <details class="faq-item">
                <summary>Comment déposer un signalement ?</summary>
                <p>Ouvrez la page <a href="<?= e(app_url('/deposer.php')) ?>">Signalement</a>, choisissez un ou plusieurs motifs, indiquez le niveau d’urgence et décrivez les faits. Vous pouvez joindre une pièce si elle est utile ; aucun compte n’est demandé.</p>
            </details>
            <details class="faq-item">
                <summary>Dois-je indiquer mon nom ou mon adresse e-mail ?</summary>
                <p>Le formulaire ne demande ni nom ni adresse e-mail. Évitez toutefois d’inclure dans votre description des informations personnelles qui ne sont pas nécessaires au traitement du signalement.</p>
            </details>
            <details class="faq-item">
                <summary>Comment retrouver mon dossier ?</summary>
                <p>Après l’envoi, un code de suivi unique s’affiche. Conservez-le en lieu sûr : il permet d’ouvrir le dossier et de poursuivre les échanges. Il ne peut pas être récupéré si vous le perdez, et toute personne qui le connaît peut accéder au dossier.</p>
            </details>
            <details class="faq-item">
                <summary>Puis-je joindre un document ou une vidéo ?</summary>
                <p>Oui. Les formats acceptés sont JPG, PNG, PDF et MP4, dans la limite de 10 Mo. La pièce jointe est conservée avec le dossier et n’est pas accessible sans le code de suivi.</p>
            </details>
            <details class="faq-item">
                <summary>Comment échanger avec l’équipe ?</summary>
                <p>Rendez-vous sur la page <a href="<?= e(app_url('/suivi.php')) ?>">Suivi</a>, saisissez votre code puis utilisez la messagerie du dossier pour lire les réponses ou envoyer un complément.</p>
            </details>
            <details class="faq-item">
                <summary>Le service garantit-il un anonymat complet ?</summary>
                <p>Non. L’application n’enregistre pas l’adresse IP dans sa base de données et le formulaire ne demande pas votre identité, mais l’hébergeur peut conserver des journaux techniques. L’appareil ou le réseau utilisé peut également laisser des traces. Consultez la <a href="<?= e(app_url('/confidentialite.php')) ?>">politique de confidentialité</a>.</p>
            </details>
            <details class="faq-item">
                <summary>Le service est-il surveillé en continu ?</summary>
                <p>Non, les signalements ne sont pas surveillés en continu. En cas de danger immédiat, contactez les services d’urgence compétents de votre région.</p>
            </details>
        </div>
        <p class="faq-contact">Vous pouvez commencer depuis la page <a href="<?= e(app_url('/deposer.php')) ?>">Déposer un signalement</a>.</p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
