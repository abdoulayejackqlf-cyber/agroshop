<?php
// client/produit.php – Détail d'un produit
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: catalogue.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT p.*, c.nom AS categorie_nom
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    WHERE p.id = :id
    LIMIT 1
');
$stmt->execute([':id' => $id]);
$produit = $stmt->fetch();

if (!$produit) {
    header('Location: catalogue.php');
    exit;
}

$message = '';
$type_msg = '';

// Ajout au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_panier'])) {
    $qte = max(1, (int)($_POST['quantite'] ?? 1));

    if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];

    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]['quantite'] += $qte;
    } else {
        $_SESSION['panier'][$id] = [
            'id'       => $produit['id'],
            'nom'      => $produit['nom'],
            'prix'     => $produit['prix'],
            'image'    => $produit['image'],
            'quantite' => $qte,
        ];
    }
    $message  = 'Produit ajouté au panier avec succès !';
    $type_msg = 'success';
}

$page_title = $produit['nom'];
require_once '../includes/header.php';
?>

<div class="container">
    <!-- Fil d'Ariane -->
    <nav style="padding:1.2rem 0;font-size:.85rem;color:var(--text-light);">
        <a href="../index.php">Accueil</a> › 
        <a href="catalogue.php">Catalogue</a> › 
        <?= htmlspecialchars($produit['nom']) ?>
    </nav>

    <?php if ($message): ?>
        <div class="alert alert-<?= $type_msg ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="product-detail">
        <!-- Image -->
        <div class="detail-img">
            <?php if ($produit['image'] && file_exists('../' . $produit['image'])): ?>
                <img src="../<?= htmlspecialchars($produit['image']) ?>"
                     alt="<?= htmlspecialchars($produit['nom']) ?>">
            <?php else: ?>
                <span>
                    <?= match(strtolower($produit['categorie_nom'] ?? '')) {
                        'céréales'            => '<i class="fa-solid fa-wheat" aria-hidden="true"></i>',
                        'légumes'             => '<i class="fa-solid fa-carrot" aria-hidden="true"></i>',
                        'fruits'              => '<i class="fa-solid fa-lemon" aria-hidden="true"></i>',
                        'légumineuses'        => '<i class="fa-solid fa-pepper" aria-hidden="true"></i>',
                        'épices & condiments' => '<i class="fa-solid fa-pepper-hot" aria-hidden="true"></i>',
                        default               => '<i class="fa-solid fa-seedling" aria-hidden="true"></i>'
                    } ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Informations -->
        <div class="detail-info">
            <?php if ($produit['categorie_nom']): ?>
                <span class="card-category"><?= htmlspecialchars(mb_strtoupper($produit['categorie_nom'], 'UTF-8')) ?></span>
            <?php endif; ?>

            <h1><?= htmlspecialchars($produit['nom']) ?></h1>
            <div class="detail-price"><?= number_format($produit['prix'], 0, ',', ' ') ?> FCFA</div>

            <p class="detail-desc"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

            <?php if ($produit['stock'] > 0): ?>
                <p style="color:var(--primary);font-size:.88rem;margin-bottom:1rem;">
                    <i class="fa-solid fa-check-circle" aria-hidden="true"></i> En stock (<?= $produit['stock'] ?> unités disponibles)
                </p>
            <?php else: ?>
                <p style="color:var(--danger);font-size:.88rem;margin-bottom:1rem;">
                    <i class="fa-solid fa-xmark-circle" aria-hidden="true"></i> Rupture de stock
                </p>
            <?php endif; ?>

            <?php if ($produit['stock'] > 0): ?>
            <form method="POST" action="">
                <div class="qty-group">
                    <label style="font-weight:600;font-size:.9rem;margin-right:.5rem;">Quantité :</label>
                    <button type="button" id="qtyMinus" aria-label="Diminuer">−</button>
                    <input type="number" id="qty" name="quantite"
                           value="1" min="1" max="<?= $produit['stock'] ?>"
                           style="width:60px;text-align:center;border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.4rem;">
                    <button type="button" id="qtyPlus" aria-label="Augmenter">+</button>
                </div>
                <button type="submit" name="ajouter_panier" class="btn btn-accent">
                    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Ajouter au panier
                </button>
            </form>
            <?php endif; ?>

            <div style="margin-top:1.5rem;">
                <a href="catalogue.php" class="btn btn-secondary btn-sm">← Retour au catalogue</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
