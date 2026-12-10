</main>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a class="footer-brand" href="<?= e(app_url('/index.php')) ?>">
                    <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                    <span>Anon<span class="brand-accent">Shield</span></span>
                </a>
                <p>Un espace confidentiel pour signaler des faits et suivre leur traitement.</p>
            </div>
            <nav class="footer-column" aria-label="Navigation de pied de page">
                <h2 class="footer-title">Navigation</h2>
                <ul class="footer-links">
                    <li><a href="<?= e(app_url('/index.php')) ?>">Accueil</a></li>
                    <li><a href="<?= e(app_url('/deposer.php')) ?>">Déposer un signalement</a></li>
                    <li><a href="<?= e(app_url('/suivi.php')) ?>">Suivre un dossier</a></li>
                </ul>
            </nav>
            <div class="footer-column">
                <h2 class="footer-title">Réseaux sociaux</h2>
                <ul class="footer-links footer-socials">
                    <li><a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i><span>LinkedIn</span></a></li>
                    <li><a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i><span>Facebook</span></a></li>
                    <li><a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" aria-hidden="true"></i><span>Instagram</span></a></li>
                    <li><a href="https://github.com/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github" aria-hidden="true"></i><span>GitHub</span></a></li>
                </ul>
            </div>
            <nav class="footer-column" aria-label="Aide et informations légales">
                <h2 class="footer-title">Aide &amp; informations</h2>
                <ul class="footer-links">
                    <li><a href="<?= e(app_url('/faq.php')) ?>">FAQ</a></li>
                    <li><a href="<?= e(app_url('/confidentialite.php')) ?>">Politique de confidentialité</a></li>
                </ul>
            </nav>
        </div>
        <div class="footer-bottom">
            <span>© <?= e(date('Y')) ?> AnonShield</span>
            <span>Sans compte. Aucune adresse IP enregistrée dans la base de données.</span>
        </div>
    </div>
</footer>
<script src="<?= e(app_url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
