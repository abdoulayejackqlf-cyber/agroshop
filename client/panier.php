<?php
// client/panier.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Actions sur le panier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $pid    = (int)($_POST['product_id'] ?? 0);

    if ($action === 'supprimer' && isset($_SESSION['panier'][$pid])) {
        unset($_SESSION['panier'][$pid]);
    } elseif ($action === 'vider') {
        $_SESSION['panier'] = [];
    } elseif ($action === 'update' && isset($_SESSION['panier'][$pid])) {
        $qte = max(1, (int)($_POST['quantite'] ?? 1));
        $_SESSION['panier'][$pid]['quantite'] = $qte;
    }
    header('Location: panier.php');
    exit;
}

$panier = $_SESSION['panier'] ?? [];
$total  = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

$page_title = 'Mon panier';
require_once '../includes/header.php';
?>

<div class="container panier-page">
    <h1 style="font-family:var(--font-display);font-size:2rem;margin-bottom:1.5rem;">
        Mon <span style="color:var(--primary);">Panier</span>
        <span style="font-size:1rem;font-family:var(--font-body);color:var(--text-light);">
            (<?= array_sum(array_column($panier, 'quantite')) ?> article<?= array_sum(array_column($panier, 'quantite')) > 1 ? 's' : '' ?>)
        </span>
    </h1>

    <?php if (empty($panier)): ?>
        <div style="text-align:center;padding:4rem 0;">
            <div style="font-size:5rem;margin-bottom:1rem;"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></div>
            <h2 style="color:var(--text-light);">Votre panier est vide</h2>
            <p style="color:var(--text-light);margin-bottom:1.5rem;">Ajoutez des produits depuis notre catalogue.</p>
            <a href="catalogue.php" class="btn btn-primary">Voir le catalogue</a>
        </div>
    <?php else: ?>

        <!-- Vider le panier -->
        <div style="text-align:right;margin-bottom:1rem;">
            <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="vider">
                <button type="submit" class="btn btn-secondary btn-sm"
                        data-confirm="Voulez-vous vraiment vider tout le panier ?">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Vider le panier
                </button>
            </form>
        </div>

        <table class="panier-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($panier as $pid => $item): ?>
                <tr>
                    <td data-label="Produit">
                        <strong><?= htmlspecialchars($item['nom']) ?></strong>
                    </td>
                    <td data-label="Prix unitaire">
                        <?= number_format($item['prix'], 0, ',', ' ') ?> FCFA
                    </td>
                    <td data-label="Quantité">
                        <form method="POST" style="display:inline-flex;align-items:center;gap:.3rem;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?= $pid ?>">
                            <input type="number" name="quantite"
                                   value="<?= $item['quantite'] ?>"
                                   min="1" max="99"
                                   style="width:55px;padding:.3rem;border:1px solid var(--border);border-radius:4px;text-align:center;"
                                   onchange="this.form.submit()">
                        </form>
                    </td>
                    <td data-label="Sous-total">
                        <strong><?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA</strong>
                    </td>
                    <td data-label="Action">
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="product_id" value="<?= $pid ?>">
                            <button type="submit" class="btn btn-danger btn-sm"
                                    data-confirm="Supprimer <?= htmlspecialchars($item['nom']) ?> du panier ?">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Récapitulatif -->
        <div class="panier-summary">
            <div style="margin-bottom:.75rem;display:flex;justify-content:space-between;font-size:.9rem;color:var(--text-mid);">
                <span>Sous-total</span>
                <span><?= number_format($total, 0, ',', ' ') ?> FCFA</span>
            </div>
            <div style="margin-bottom:.75rem;display:flex;justify-content:space-between;font-size:.9rem;color:var(--text-mid);">
                <span>Livraison</span>
                <span style="color:var(--primary);">Gratuite</span>
            </div>
            <div class="total-row">
                <span>Total</span>
                <span><?= number_format($total, 0, ',', ' ') ?> FCFA</span>
            </div>
            <div style="margin-top:1.2rem;">
                        <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="commande.php" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Valider la commande
                    </a>
                <?php else: ?>
                    <a href="../auth/connexion.php" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i> Connectez-vous pour commander
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
