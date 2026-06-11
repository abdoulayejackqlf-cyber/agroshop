<?php
// admin/produits.php – CRUD complet des produits
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../auth/connexion.php');
    exit;
}

$message  = '';
$type_msg = '';
$action   = $_GET['action'] ?? 'liste';
$edit_id  = (int)($_GET['id'] ?? 0);

// Catégories pour le select
$categories = $pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();

// ── SUPPRIMER ──────────────────────────────────────────────
if ($action === 'supprimer' && $edit_id > 0) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $edit_id]);
    header('Location: produits.php?msg=supprime');
    exit;
}

// ── TRAITEMENT FORMULAIRE (ajout / modification) ───────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom']         ?? '');
    $prix     = (float)($_POST['prix']     ?? 0);
    $desc     = trim($_POST['description'] ?? '');
    $cat_id   = (int)($_POST['categorie_id'] ?? 0) ?: null;
    $stock    = (int)($_POST['stock']      ?? 0);
    $post_id  = (int)($_POST['product_id'] ?? 0);

    // Gestion de l'image
    $image_path = $_POST['current_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $ext_allowed = ['jpg','jpeg','png','webp','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $ext_allowed) && $_FILES['image']['size'] < 2 * 1024 * 1024) {
            $upload_dir = '../assets/images/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename   = 'prod_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
            $image_path = 'assets/images/' . $filename;
        }
    }

    if ($post_id > 0) {
        // Modification
        $stmt = $pdo->prepare('
            UPDATE products
            SET nom=:nom, prix=:prix, description=:desc,
                categorie_id=:cat, stock=:stock, image=:img
            WHERE id=:id
        ');
        $stmt->execute([
            ':nom' => $nom, ':prix' => $prix, ':desc' => $desc,
            ':cat' => $cat_id, ':stock' => $stock,
            ':img' => $image_path, ':id' => $post_id,
        ]);
        header('Location: produits.php?msg=modifie');
    } else {
        // Ajout
        $stmt = $pdo->prepare('
            INSERT INTO products (nom, prix, description, categorie_id, stock, image)
            VALUES (:nom, :prix, :desc, :cat, :stock, :img)
        ');
        $stmt->execute([
            ':nom' => $nom, ':prix' => $prix, ':desc' => $desc,
            ':cat' => $cat_id, ':stock' => $stock, ':img' => $image_path,
        ]);
        header('Location: produits.php?msg=ajoute');
    }
    exit;
}

// ── CHARGER PRODUIT POUR MODIFICATION ──────────────────────
$produit_edit = null;
if ($action === 'modifier' && $edit_id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $edit_id]);
    $produit_edit = $stmt->fetch();
}

// ── MESSAGE DE RETOUR ───────────────────────────────────────
if (isset($_GET['msg'])) {
    $msgs = [
        'ajoute'   => ['Produit ajouté avec succès !', 'success'],
        'modifie'  => ['Produit modifié avec succès !', 'success'],
        'supprime' => ['Produit supprimé.', 'info'],
    ];
    if (isset($msgs[$_GET['msg']])) {
        [$message, $type_msg] = $msgs[$_GET['msg']];
    }
}

// ── LISTE DES PRODUITS ──────────────────────────────────────
$produits = $pdo->query('
    SELECT p.*, c.nom AS categorie_nom
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.created_at DESC
')->fetchAll();

$page_title = 'Gestion des produits';
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="dashboard.php"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Tableau de bord</a>
        <a href="produits.php" class="active"><i class="fa-solid fa-box" aria-hidden="true"></i> Produits</a>
        <a href="commandes.php"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Commandes</a>
        <a href="../index.php"><i class="fa-solid fa-globe" aria-hidden="true"></i> Voir le site</a>
        <a href="../auth/logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</a>
    </aside>

    <div class="admin-content">
        <?php if ($message): ?>
            <div class="alert alert-<?= $type_msg ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($action === 'ajouter' || $action === 'modifier'): ?>
        <!-- ─────────────── FORMULAIRE AJOUT / MODIFICATION ─────────────── -->
        <h1><?= $action === 'modifier' ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:2rem;max-width:640px;">
            <form method="POST" action="" enctype="multipart/form-data" data-validate>
                <?php if ($produit_edit): ?>
                    <input type="hidden" name="product_id" value="<?= $produit_edit['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($produit_edit['image'] ?? '') ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nom">Nom du produit *</label>
                    <input type="text" id="nom" name="nom" class="form-control" required
                           value="<?= htmlspecialchars($produit_edit['nom'] ?? '') ?>">
                    <span class="form-error"></span>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="form-group">
                        <label for="prix">Prix (FCFA) *</label>
                        <input type="number" id="prix" name="prix" class="form-control"
                               min="0" step="50" required
                               value="<?= htmlspecialchars($produit_edit['prix'] ?? '') ?>">
                        <span class="form-error"></span>
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock *</label>
                        <input type="number" id="stock" name="stock" class="form-control"
                               min="0" required
                               value="<?= htmlspecialchars($produit_edit['stock'] ?? '0') ?>">
                        <span class="form-error"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="categorie_id">Catégorie</label>
                    <select id="categorie_id" name="categorie_id" class="form-control">
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= (($produit_edit['categorie_id'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(mb_strtoupper($cat['nom'], 'UTF-8')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-control"
                              rows="4" required
                              style="resize:vertical;"><?= htmlspecialchars($produit_edit['description'] ?? '') ?></textarea>
                    <span class="form-error"></span>
                </div>

                <div class="form-group">
                    <label for="imageUpload">Image du produit</label>
                    <?php if (!empty($produit_edit['image'])): ?>
                        <p style="font-size:.8rem;color:var(--text-light);margin-bottom:.4rem;">
                            Image actuelle : <?= htmlspecialchars($produit_edit['image']) ?>
                        </p>
                    <?php endif; ?>
                    <input type="file" id="imageUpload" name="image"
                           class="form-control" accept="image/*">
                    <img id="imagePreview" src="" alt="Aperçu" style="display:none;margin-top:.5rem;max-height:120px;border-radius:6px;">
                </div>

                <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">
                        <?= $action === 'modifier' ? '<i class="fa-solid fa-save" aria-hidden="true"></i> Enregistrer' : '<i class="fa-solid fa-plus" aria-hidden="true"></i> Ajouter' ?>
                    </button>
                    <a href="produits.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>

        <?php else: ?>
        <!-- ─────────────── LISTE DES PRODUITS ─────────────── -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;">
            <h1>Produits <span style="color:var(--text-light);font-size:1rem;">(<?= count($produits) ?>)</span></h1>
            <a href="produits.php?action=ajouter" class="btn btn-primary">+ Ajouter un produit</a>
        </div>

        <!-- Recherche rapide -->
        <div style="margin-bottom:1rem;">
                 <input type="text" id="searchInput" class="form-control"
                     placeholder="Rechercher un produit..." style="max-width:350px;">
        </div>

        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $p): ?>
                    <tr class="product-row"
                        data-name="<?= htmlspecialchars(strtolower($p['nom'])) ?>"
                        data-category="<?= htmlspecialchars(strtolower($p['categorie_nom'] ?? '')) ?>">
                        <td>#<?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                        <td><?= $p['categorie_nom'] ? htmlspecialchars(mb_strtoupper($p['categorie_nom'], 'UTF-8')) : '–' ?></td>
                        <td><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <span style="color:<?= $p['stock'] > 0 ? 'var(--success)' : 'var(--danger)' ?>;font-weight:600;">
                                <?= $p['stock'] ?>
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:.4rem;flex-wrap:wrap;">
                                <a href="produits.php?action=modifier&id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">
                                    <i class="fa-solid fa-pen" aria-hidden="true"></i> Modifier
                                </a>
                                <a href="produits.php?action=supprimer&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Supprimer le produit « <?= htmlspecialchars($p['nom']) ?> » définitivement ?">
                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
