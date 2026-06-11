<?php
// client/commande.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Protection : utilisateur connecté obligatoire
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/connexion.php');
    exit;
}

$panier = $_SESSION['panier'] ?? [];
if (empty($panier)) {
    header('Location: panier.php');
    exit;
}

// Calcul du total
$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_commande'])) {
    $adresse   = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if (empty($adresse)) {
        $erreur = 'Veuillez renseigner votre adresse de livraison.';
    } elseif (empty($telephone) || !preg_match('/^[0-9 +()\-]{6,20}$/', $telephone)) {
        $erreur = 'Veuillez renseigner un numéro de téléphone valide.';
    } else {
        // S'assurer que la colonne `telephone` existe (ajout si nécessaire)
        try {
            $col = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'telephone'");
            $col->execute();
            if ($col->rowCount() === 0) {
                $pdo->exec("ALTER TABLE orders ADD telephone VARCHAR(30) DEFAULT NULL");
            }
        } catch (PDOException $e) {
            // Ignorer l'erreur et continuer : l'insertion peut échouer plus tard si la colonne n'existe pas
        }

        // Insérer la commande (avec le téléphone)
        $stmt = $pdo->prepare('
            INSERT INTO orders (user_id, adresse, telephone, total) VALUES (:uid, :adresse, :telephone, :total)
        ');
        $stmt->execute([
            ':uid'       => $_SESSION['user_id'],
            ':adresse'   => $adresse,
            ':telephone' => $telephone,
            ':total'     => $total,
        ]);
        $order_id = $pdo->lastInsertId();

        // Insérer les détails de la commande
        $stmtD = $pdo->prepare('
            INSERT INTO order_details (order_id, product_id, quantite, prix_unitaire)
            VALUES (:oid, :pid, :qte, :prix)
        ');
        foreach ($panier as $pid => $item) {
            $stmtD->execute([
                ':oid'  => $order_id,
                ':pid'  => $item['id'],
                ':qte'  => $item['quantite'],
                ':prix' => $item['prix'],
            ]);
        }

        // Vider le panier
        $_SESSION['panier'] = [];

        header('Location: mes_commandes.php?succes=1');
        exit;
    }
}

$page_title = 'Finaliser la commande';
require_once '../includes/header.php';
?>

<div class="container" style="padding-top:2.5rem;padding-bottom:3rem;max-width:760px;">
    <h1 style="font-family:var(--font-display);font-size:2rem;margin-bottom:1.5rem;">
        Finaliser la <span style="color:var(--primary);">commande</span>
    </h1>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <!-- Récapitulatif -->
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:2rem;">
        <h3 style="margin-bottom:1rem;">Récapitulatif</h3>
        <?php foreach ($panier as $item): ?>
            <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);font-size:.9rem;">
                <span><?= htmlspecialchars($item['nom']) ?> × <?= $item['quantite'] ?></span>
                <strong><?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA</strong>
            </div>
        <?php endforeach; ?>
        <div style="display:flex;justify-content:space-between;padding-top:1rem;font-size:1.1rem;font-weight:700;">
            <span>Total</span>
            <span style="color:var(--primary-dark);"><?= number_format($total, 0, ',', ' ') ?> FCFA</span>
        </div>
    </div>

    <!-- Formulaire livraison -->
    <form method="POST" action="" data-validate>
        <div class="form-group">
            <label for="adresse">Adresse de livraison *</label>
            <textarea id="adresse" name="adresse" class="form-control" rows="3"
                      placeholder="Ex : Quartier Almadies, Villa 42, Dakar" required
                      style="resize:vertical;"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
            <span class="form-error"></span>
        </div>

        <div class="form-group">
            <label for="telephone">Numéro de téléphone *</label>
            <input id="telephone" name="telephone" type="tel" class="form-control"
                   placeholder="Ex : +221 77 000 00 00" required
                   value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            <span class="form-error"></span>
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <button type="submit" name="valider_commande" class="btn btn-accent">
                <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Confirmer la commande
            </button>
            <a href="panier.php" class="btn btn-secondary">← Retour au panier</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
