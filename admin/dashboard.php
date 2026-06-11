<?php
// admin/dashboard.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Protection : admin uniquement
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header('Location: ../auth/connexion.php');
    exit;
}

// Statistiques
$nb_produits  = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$nb_commandes = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$nb_clients   = $pdo->query('SELECT COUNT(*) FROM users WHERE is_admin = 0')->fetchColumn();
$ca_total     = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE statut = 'Validée'")->fetchColumn();

// Dernières commandes
$dernieres = $pdo->query('
    SELECT o.*, u.nom AS client_nom
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
')->fetchAll();

$page_title = 'Tableau de bord';
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <h3>Administration</h3>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Tableau de bord</a>
        <a href="produits.php"><i class="fa-solid fa-box" aria-hidden="true"></i> Produits</a>
        <a href="commandes.php"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Commandes</a>
        <a href="../index.php"><i class="fa-solid fa-globe" aria-hidden="true"></i> Voir le site</a>
        <a href="../auth/logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</a>
    </aside>

    <!-- Contenu -->
    <div class="admin-content">
        <h1>Tableau de bord</h1>
        <p style="color:var(--text-light);margin-bottom:1.5rem;">
            Bonjour <?= htmlspecialchars($_SESSION['user_nom']) ?>
        </p>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $nb_produits ?></div>
                <div class="stat-label">Produits</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $nb_commandes ?></div>
                <div class="stat-label">Commandes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $nb_clients ?></div>
                <div class="stat-label">Clients</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="font-size:1.4rem;">
                    <?= number_format($ca_total, 0, ',', ' ') ?>
                </div>
                <div class="stat-label">CA validé (FCFA)</div>
            </div>
        </div>

        <!-- Accès rapides -->
        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2.5rem;">
            <a href="produits.php?action=ajouter" class="btn btn-primary">+ Ajouter un produit</a>
            <a href="commandes.php" class="btn btn-secondary">Voir les commandes</a>
        </div>

        <!-- Dernières commandes -->
        <h2 style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:1rem;">
            Dernières commandes
        </h2>
        <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dernieres as $cmd): ?>
                <tr>
                    <td><strong>#<?= str_pad($cmd['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                    <td><?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <?php $bc = match($cmd['statut']) { 'Validée' => 'badge-success', 'Annulée' => 'badge-danger', default => 'badge-warning' }; ?>
                        <span class="badge <?= $bc ?>"><?= $cmd['statut'] ?></span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($cmd['created_at'])) ?></td>
                    <td>
                        <a href="commandes.php?id=<?= $cmd['id'] ?>" class="btn btn-secondary btn-sm">Gérer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
