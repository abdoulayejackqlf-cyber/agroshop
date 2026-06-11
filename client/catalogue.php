<?php
// client/catalogue.php
require_once '../config/db.php';

$page_title = 'Catalogue';
require_once '../includes/header.php';

// Récupérer toutes les catégories pour le filtre
$categories = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();

// Récupérer tous les produits
$stmt = $pdo->prepare('
    SELECT p.*, c.nom AS categorie_nom
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.created_at DESC
');
$stmt->execute();
$produits = $stmt->fetchAll();
?>

<div class="container" style="padding-top:2.5rem;padding-bottom:3rem;">
    <h1 style="font-family:var(--font-display);font-size:2rem;margin-bottom:.5rem;">
        Notre <span style="color:var(--primary);">Catalogue</span>
    </h1>
    <p style="color:var(--text-light);margin-bottom:2rem;">
        <?= count($produits) ?> produit<?= count($produits) > 1 ? 's' : '' ?> disponibles
    </p>

    <!-- Contrôles de recherche et filtrage -->
    <div class="catalogue-controls">
        <div class="search-box">
            <input type="text" id="searchInput" class="form-control"
                   placeholder="Rechercher un produit..." aria-label="Rechercher">
        </div>
        <select id="filterCategory" class="form-control filter-select" aria-label="Filtrer par catégorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars(strtolower($cat['nom'])) ?>">
                    <?= htmlspecialchars(mb_strtoupper($cat['nom'], 'UTF-8')) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Message si aucun résultat -->
    <p id="noResult" style="display:none;text-align:center;color:var(--text-light);padding:2rem;">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Aucun produit ne correspond à votre recherche.
    </p>

    <!-- Grille des produits -->
    <div class="products-grid">
        <?php foreach ($produits as $produit): ?>
        <article class="product-card fade-in-up"
                 data-name="<?= htmlspecialchars(strtolower($produit['nom'])) ?>"
                 data-category="<?= htmlspecialchars(strtolower($produit['categorie_nom'] ?? '')) ?>"
                 data-desc="<?= htmlspecialchars(strtolower($produit['description'] ?? '')) ?>">

            <?php if ($produit['image'] && file_exists('../' . $produit['image'])): ?>
                <img class="card-img"
                     src="../<?= htmlspecialchars($produit['image']) ?>"
                     alt="<?= htmlspecialchars($produit['nom']) ?>"
                     loading="lazy">
            <?php else: ?>
                <div class="card-img-placeholder" aria-hidden="true">
                    <?= match(strtolower($produit['categorie_nom'] ?? '')) {
                        'céréales'            => '<i class="fa-solid fa-wheat" aria-hidden="true"></i>',
                        'légumes'             => '<i class="fa-solid fa-carrot" aria-hidden="true"></i>',
                        'fruits'              => '<i class="fa-solid fa-lemon" aria-hidden="true"></i>',
                        'légumineuses'        => '<i class="fa-solid fa-pepper" aria-hidden="true"></i>',
                        'épices & condiments' => '<i class="fa-solid fa-pepper-hot" aria-hidden="true"></i>',
                        default               => '<i class="fa-solid fa-seedling" aria-hidden="true"></i>'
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
                    <a href="produit.php?id=<?= $produit['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
