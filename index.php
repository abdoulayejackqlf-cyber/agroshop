<?php
// index.php – Page d'accueil AgriShop
require_once 'config/db.php';

$page_title = 'Accueil';
require_once 'includes/header.php';

$stmt = $pdo->prepare('
    -- Récupérer les produits vedettes (8 premiers)
    SELECT p.*, c.nom AS categorie_nom
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.created_at DESC
    LIMIT 8
');
$stmt->execute();
$produits_vedettes = $stmt->fetchAll();
?>

<!-- ======================== HERO ======================== -->
<section class="hero">
    <div class="container">
        <div class="hero-slides">
            <div class="slide active hero-content">
                <span class="hero-eyebrow"><i class="fa-solid fa-seedling" aria-hidden="true"></i> Directement des producteurs locaux</span>
                <h1>La fraîcheur des <span>champs sénégalais</span>, livrée chez vous</h1>
                <p>Découvrez nos produits agricoles sélectionnés : céréales, légumes frais, fruits de saison et bien plus encore.</p>
                <div class="hero-actions">
                    <a href="client/catalogue.php" class="btn btn-accent">Voir le catalogue</a>
                    <a href="#apropos" class="btn btn-secondary" style="border-color:rgba(255,255,255,.5);color:#fff;">En savoir plus</a>
                </div>
            </div>
            <div class="slide hero-content">
                <span class="hero-eyebrow"><i class="fa-solid fa-award" aria-hidden="true"></i> Qualité certifiée</span>
                <h1>Des produits <span>100% naturels</span>, sans intermédiaire</h1>
                <p>AgriShop vous connecte directement aux agriculteurs pour une alimentation saine et traçable.</p>
                <div class="hero-actions">
                    <a href="client/catalogue.php" class="btn btn-accent">Commander maintenant</a>
                </div>
            </div>
            <div class="slide hero-content">
                <span class="hero-eyebrow"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Livraison rapide</span>
                <h1>Commandez en ligne, <span>recevez à domicile</span></h1>
                <p>Passez votre commande depuis votre téléphone ou ordinateur et recevez vos produits en 24h à Dakar.</p>
                <div class="hero-actions">
                    <a href="auth/inscription.php" class="btn btn-accent">Créer mon compte</a>
                </div>
            </div>
            <div class="carousel-dots">
                <button class="active" aria-label="Slide 1"></button>
                <button aria-label="Slide 2"></button>
                <button aria-label="Slide 3"></button>
            </div>
        </div>
    </div>
</section>

<!-- ======================== PRODUITS VEDETTES ======================== -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in-up">
            <h2>Produits <span>vedettes</span></h2>
            <a href="client/catalogue.php" class="btn btn-secondary btn-sm">Tout voir →</a>
        </div>

        <div class="products-grid">
            <?php foreach ($produits_vedettes as $produit): ?>
            <article class="product-card fade-in-up"
                     data-name="<?= htmlspecialchars(strtolower($produit['nom'])) ?>"
                     data-category="<?= htmlspecialchars(strtolower($produit['categorie_nom'] ?? '')) ?>">

                <?php if ($produit['image'] && file_exists($produit['image'])): ?>
                    <img class="card-img"
                         src="<?= htmlspecialchars($produit['image']) ?>"
                         alt="<?= htmlspecialchars($produit['nom']) ?>"
                         loading="lazy">
                <?php else: ?>
                    <div class="card-img-placeholder" aria-hidden="true">
                        <?= match(strtolower($produit['categorie_nom'] ?? '')) {
                            'céréales'          => '<i class="fa-solid fa-wheat" aria-hidden="true"></i>',
                                'légumes'           => '<i class="fa-solid fa-carrot" aria-hidden="true"></i>',
                                'fruits'            => '<i class="fa-solid fa-lemon" aria-hidden="true"></i>',
                                'légumineuses'      => '<i class="fa-solid fa-pepper" aria-hidden="true"></i>',
                                'épices & condiments' => '<i class="fa-solid fa-pepper-hot" aria-hidden="true"></i>',
                                default             => '<i class="fa-solid fa-seedling" aria-hidden="true"></i>'
                        } ?>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <?php if ($produit['categorie_nom']): ?>
                        <span class="card-category"><?= htmlspecialchars(mb_strtoupper($produit['categorie_nom'], 'UTF-8')) ?></span>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($produit['nom']) ?></h3>
                    <p><?= htmlspecialchars($produit['description']) ?></p>
                    <div class="card-footer-row">
                        <span class="product-price"><?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA</span>
                        <a href="client/produit.php?id=<?= $produit['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================== À PROPOS ======================== -->
<section class="section" id="apropos">
    <div class="container">
        <div class="about-section fade-in-up">
            <div>
                <h2>Pourquoi choisir <strong>AgriShop</strong> ?</h2>
                <p style="color:var(--text-mid);margin-bottom:1.5rem;line-height:1.8;">
                    AgriShop est une boutique en ligne dédiée aux produits agricoles locaux du Sénégal.
                    Notre mission : valoriser le travail des producteurs locaux et offrir aux consommateurs
                    des produits frais, sains et traçables.
                </p>
                <div class="about-features">
                    <div class="about-feature"><i class="fa-solid fa-check-circle" aria-hidden="true"></i><span>Produits 100% locaux et frais</span></div>
                    <div class="about-feature"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><span>Livraison en 24h à Dakar</span></div>
                    <div class="about-feature"><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i><span>Prix justes, directs du producteur</span></div>
                    <div class="about-feature"><i class="fa-solid fa-lock" aria-hidden="true"></i><span>Paiement sécurisé à la livraison</span></div>
                    <div class="about-feature"><i class="fa-solid fa-box" aria-hidden="true"></i><span>Emballage écologique et naturel</span></div>
                </div>
            </div>
            <div style="text-align:center;">
                <div class="logo-wrap" aria-hidden="true">
                    <img src="<?= $root ?>assets/images/logo.png" alt="AgriShop" class="logo-img logo-icon" aria-hidden="true">
                </div>
                <p style="margin-top:1rem;color:var(--primary-dark);font-weight:700;font-family:var(--font-display);font-size:1.3rem;">
                    De la terre à votre table
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
