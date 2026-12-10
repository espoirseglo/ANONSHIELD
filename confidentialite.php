<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Politique de confidentialité — AnonShield';
$currentPage = '';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Vos données</span>
        <h1>Politique de confidentialité</h1>
        <p>Cette page décrit les données traitées par la version actuelle d’AnonShield et les limites à connaître.</p>
    </div>
</section>
<section class="section page-content">
    <div class="container legal-content">
        <aside class="legal-notice">
            <strong>Informations à compléter par l’exploitant</strong>
            <p>Cette notice reflète les traitements techniques visibles dans l’application. Avant sa mise en production, l’exploitant doit notamment renseigner son identité et ses coordonnées, les bases juridiques applicables et les durées de conservation.</p>
        </aside>

        <section class="legal-section">
            <h2>Données traitées</h2>
            <p>Lors d’un signalement, l’application enregistre le code de suivi, les motifs choisis, le niveau d’urgence, la description, le statut et les dates du dossier. Si le motif « Autre » est sélectionné, le texte associé est également enregistré.</p>
            <p>Si vous ajoutez une pièce, le fichier, son nom d’origine et son type sont conservés avec le dossier. Les échanges de la messagerie (contenu, expéditeur et date) sont également enregistrés. Le formulaire ne demande ni nom ni adresse e-mail, mais le contenu que vous fournissez peut vous identifier.</p>
        </section>

        <section class="legal-section">
            <h2>Utilisation et accès</h2>
            <p>Ces données servent à recevoir, examiner et suivre les signalements, ainsi qu’à permettre les échanges associés. Elles sont stockées dans la base de données et, pour les pièces jointes, dans un espace de stockage prévu à cet effet. L’accès aux dossiers est réservé aux personnes autorisées à administrer le service ; le code de suivi permet de consulter le dossier et d’y envoyer des messages.</p>
            <p>Les identifiants de l’administration sont stockés sous forme de hash de mot de passe. L’application utilise également une session technique pour protéger les formulaires et l’accès à l’administration.</p>
        </section>

        <section class="legal-section">
            <h2>Adresse IP, hébergement et services externes</h2>
            <p>L’application n’enregistre pas votre adresse IP dans sa base de données. L’hébergeur ou le serveur web peut néanmoins produire des journaux techniques ; leur contenu et leur durée de conservation dépendent de la configuration de l’hébergement.</p>
            <p>Les polices de caractères sont chargées depuis Google Fonts. Votre navigateur contacte ce service pour afficher les pages. Les liens vers LinkedIn, Facebook, Instagram et GitHub ouvrent leurs sites respectifs ; leurs propres politiques s’appliquent lorsque vous les consultez.</p>
        </section>

        <section class="legal-section">
            <h2>Cookies et sécurité</h2>
            <p>Une session technique est utilisée pour le fonctionnement et la protection des formulaires. L’application ne configure pas de cookies publicitaires ni d’outil de mesure d’audience.</p>
            <p>Gardez votre code de suivi secret : toute personne qui le possède peut accéder au dossier. L’application ne garantit pas un anonymat complet face à l’appareil utilisé, au réseau ou aux journaux de l’hébergeur. En production, le site doit être servi en HTTPS.</p>
        </section>

        <section class="legal-section">
            <h2>Conservation et demandes relatives à vos données</h2>
            <p>Aucune durée de conservation automatique n’est configurée dans l’application. L’exploitant doit définir et appliquer les règles de conservation et de suppression adaptées.</p>
            <p>Pour toute demande relative à vos données ou pour exercer les droits applicables, contactez le responsable du traitement. Son identité et ses coordonnées doivent être ajoutées à cette notice par l’exploitant avant la mise en production.</p>
        </section>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
