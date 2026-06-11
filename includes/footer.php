
</main><!-- /.site-main -->

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <div class="brand-main">
                <img src="<?= $root ?>assets/images/logo.png" alt="AgriShop" class="logo-img logo-icon">
                <span class="logo-text">Agri<strong>Shop</strong></span>
            </div>
            <p>La plateforme de référence pour les produits agricoles locaux du Sénégal.</p>
        </div>
        <div class="footer-links">
            <h4>Navigation</h4>
            <ul>
                <li><a href="<?= $root ?>index.php">Accueil</a></li>
                <li><a href="<?= $root ?>client/catalogue.php">Catalogue</a></li>
                <li><a href="<?= $root ?>client/panier.php">Panier</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Dakar, Sénégal</p>
            <p><i class="fa-solid fa-phone" aria-hidden="true"></i> +221 77 254 25 15</p>
            <p><i class="fa-solid fa-envelope" aria-hidden="true"></i> abdoulayediack91@gmail.com</p>
        </div>
        <div class="footer-social">
            <h4>Réseaux sociaux</h4>
            <div class="social-links">
                <a href="#" aria-label="Facebook">Facebook</a>
                <a href="#" aria-label="Instagram">Instagram</a>
                <a href="#" aria-label="WhatsApp">WhatsApp</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> AgriShop – Tous droits réservés.</p>
    </div>
</footer>

<!-- Modale de confirmation personnalisée (réutilisable) -->
<div class="modal-overlay" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <h3 id="modalTitle">Confirmer la suppression</h3>
        <p id="modalMessage">Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.</p>
        <div class="modal-actions">
            <button class="btn btn-secondary" id="modalCancel">Annuler</button>
            <button class="btn btn-danger" id="modalConfirm">Supprimer</button>
        </div>
    </div>
</div>

<script src="<?= $root ?>assets/js/main.js"></script>
<!-- Feather Icons (SVG) -->
<script src="https://unpkg.com/feather-icons"></script>
<script>document.addEventListener('DOMContentLoaded', function(){ if (typeof feather !== 'undefined') feather.replace(); });</script>
</body>
</html>
