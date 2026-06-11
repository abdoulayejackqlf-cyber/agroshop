<?php
// admin/commandes.php – Gestion des commandes (CRUD)
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../auth/connexion.php');
    exit;
}

$action  = $_GET['action'] ?? 'liste';
$cmd_id  = (int)($_GET['id'] ?? 0);
$message = '';
$type_msg = '';

// ── CHANGER STATUT ──────────────────────────────────────────
if (in_array($action, ['valider', 'annuler']) && $cmd_id > 0) {
    $nouveau = ($action === 'valider') ? 'Validée' : 'Annulée';
    $stmt = $pdo->prepare("UPDATE orders SET statut = :statut WHERE id = :id");
    $stmt->execute([':statut' => $nouveau, ':id' => $cmd_id]);
    header('Location: commandes.php?msg=' . ($action === 'valider' ? 'validee' : 'annulee'));
    exit;
}

// ── SUPPRIMER ──────────────────────────────────────────────
if ($action === 'supprimer' && $cmd_id > 0) {
    $pdo->prepare('DELETE FROM orders WHERE id = :id')->execute([':id' => $cmd_id]);
    header('Location: commandes.php?msg=supprimee');
    exit;
}

// ── MODIFIER ADRESSE ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_commande'])) {
    $id_cmd  = (int)$_POST['order_id'];
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $statut  = $_POST['statut'] ?? 'En attente';

    if ($adresse) {
        $stmt = $pdo->prepare('UPDATE orders SET adresse=:adresse, statut=:statut, telephone=:telephone WHERE id=:id');
        $stmt->execute([':adresse' => $adresse, ':statut' => $statut, ':telephone' => $telephone, ':id' => $id_cmd]);
    }
    header('Location: commandes.php?msg=modifiee');
    exit;
}

// Messages
if (isset($_GET['msg'])) {
    $msgs = [
        'validee'   => ['Commande validée avec succès.', 'success'],
        'annulee'   => ['Commande annulée.', 'info'],
        'supprimee' => ['Commande supprimée.', 'info'],
        'modifiee'  => ['Commande mise à jour.', 'success'],
    ];
    if (isset($msgs[$_GET['msg']])) [$message, $type_msg] = $msgs[$_GET['msg']];
}

// ── CHARGER COMMANDE POUR MODIFICATION ─────────────────────
$cmd_edit = null;
if ($action === 'modifier' && $cmd_id > 0) {
    $stmt = $pdo->prepare('SELECT o.*, u.nom AS client_nom FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=:id');
    $stmt->execute([':id' => $cmd_id]);
    $cmd_edit = $stmt->fetch();
    // Détails produits de la commande
    $stmt2 = $pdo->prepare('
        SELECT od.*, p.nom AS produit_nom
        FROM order_details od
        JOIN products p ON od.product_id = p.id
        WHERE od.order_id = :oid
    ');
    $stmt2->execute([':oid' => $cmd_id]);
    $cmd_details = $stmt2->fetchAll();
}

// ── LISTE DES COMMANDES ─────────────────────────────────────
$commandes = $pdo->query('
    SELECT o.*, u.nom AS client_nom,
           (SELECT COUNT(*) FROM order_details WHERE order_id=o.id) AS nb_articles
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
')->fetchAll();

$page_title = 'Gestion des commandes';
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="dashboard.php"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Tableau de bord</a>
        <a href="produits.php"><i class="fa-solid fa-box" aria-hidden="true"></i> Produits</a>
        <a href="commandes.php" class="active"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Commandes</a>
        <a href="../index.php"><i class="fa-solid fa-globe" aria-hidden="true"></i> Voir le site</a>
        <a href="../auth/logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</a>
    </aside>

    <div class="admin-content">
        <?php if ($message): ?>
            <div class="alert alert-<?= $type_msg ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($action === 'modifier' && $cmd_edit): ?>
        <!-- ──────────── FORMULAIRE MODIFICATION ──────────── -->
        <h1>Modifier la commande #<?= str_pad($cmd_edit['id'], 4, '0', STR_PAD_LEFT) ?></h1>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:2rem;max-width:600px;margin-bottom:2rem;">
            <!-- Produits de la commande -->
            <h3 style="margin-bottom:.75rem;">Articles commandés</h3>
            <?php foreach ($cmd_details as $d): ?>
                <div style="display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid var(--border);font-size:.9rem;">
                    <span><?= htmlspecialchars($d['produit_nom']) ?> × <?= $d['quantite'] ?></span>
                    <strong><?= number_format($d['prix_unitaire'] * $d['quantite'], 0, ',', ' ') ?> FCFA</strong>
                </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;padding-top:.75rem;font-weight:700;">
                <span>Total</span>
                <span><?= number_format($cmd_edit['total'], 0, ',', ' ') ?> FCFA</span>
            </div>
        </div>

        <form method="POST" action="" data-validate style="max-width:600px;">
            <input type="hidden" name="order_id" value="<?= $cmd_edit['id'] ?>">
            <div class="form-group">
                <label>Client</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($cmd_edit['client_nom']) ?>" disabled>
            </div>
            <div class="form-group">
                <label for="adresse">Adresse de livraison *</label>
                <textarea id="adresse" name="adresse" class="form-control" rows="3" required
                          style="resize:vertical;"><?= htmlspecialchars($cmd_edit['adresse']) ?></textarea>
                <span class="form-error"></span>
            </div>
            <div class="form-group">
                <label for="telephone">Numéro de téléphone</label>
                <input id="telephone" name="telephone" type="tel" class="form-control"
                       value="<?= htmlspecialchars($cmd_edit['telephone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="statut">Statut *</label>
                <select id="statut" name="statut" class="form-control">
                    <option value="En attente" <?= $cmd_edit['statut'] === 'En attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="Validée"   <?= $cmd_edit['statut'] === 'Validée'   ? 'selected' : '' ?>>Validée</option>
                    <option value="Annulée"   <?= $cmd_edit['statut'] === 'Annulée'   ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div style="display:flex;gap:.75rem;">
                <button type="submit" name="save_commande" class="btn btn-primary"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Enregistrer</button>
                <a href="commandes.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>

        <?php else: ?>
        <!-- ──────────── LISTE DES COMMANDES ──────────── -->
        <h1>Commandes <span style="color:var(--text-light);font-size:1rem;">(<?= count($commandes) ?>)</span></h1>

        <div style="overflow-x:auto;margin-top:1rem;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Articles</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td><strong>#<?= str_pad($cmd['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                        <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                        <td><?= htmlspecialchars($cmd['telephone'] ?? '') ?></td>
                        <td><?= $cmd['nb_articles'] ?></td>
                        <td><?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <?php $bc = match($cmd['statut']) { 'Validée' => 'badge-success', 'Annulée' => 'badge-danger', default => 'badge-warning' }; ?>
                            <span class="badge <?= $bc ?>"><?= $cmd['statut'] ?></span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($cmd['created_at'])) ?></td>
                        <td>
                                            <div style="display:flex;gap:.3rem;flex-wrap:wrap;">
                                                <a href="commandes.php?action=modifier&id=<?= $cmd['id'] ?>" class="btn btn-secondary btn-sm">
                                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                </a>
                                                <?php if ($cmd['statut'] === 'En attente'): ?>
                                                    <a href="commandes.php?action=valider&id=<?= $cmd['id'] ?>" class="btn btn-primary btn-sm" data-confirm="Valider la commande #<?= $cmd['id'] ?> ?" data-confirm-title="Valider la commande">
                                                        <i class="fa-solid fa-check-circle" aria-hidden="true"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="commandes.php?action=supprimer&id=<?= $cmd['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Supprimer définitivement la commande #<?= $cmd['id'] ?> ?" data-confirm-title="Supprimer la commande">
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
