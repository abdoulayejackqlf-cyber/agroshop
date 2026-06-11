<?php
// client/mes_commandes.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/connexion.php');
    exit;
}

// Récupérer les commandes de l'utilisateur connecté
$stmt = $pdo->prepare('
    SELECT o.*,
           (SELECT COUNT(*) FROM order_details WHERE order_id = o.id) AS nb_articles
    FROM orders o
    WHERE o.user_id = :uid
    ORDER BY o.created_at DESC
');
$stmt->execute([':uid' => $_SESSION['user_id']]);
$commandes = $stmt->fetchAll();

$page_title = 'Mes commandes';
require_once '../includes/header.php';
?>

<div class="container" style="padding-top:2.5rem;padding-bottom:3rem;">
    <h1 style="font-family:var(--font-display);font-size:2rem;margin-bottom:1.5rem;">
        Mes <span style="color:var(--primary);">Commandes</span>
    </h1>

    <?php if (isset($_GET['succes'])): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Votre commande a été enregistrée avec succès ! Nous vous contacterons bientôt.
        </div>
    <?php endif; ?>

    <?php if (empty($commandes)): ?>
        <div style="text-align:center;padding:3rem 0;">
            <div style="font-size:4rem;margin-bottom:1rem;"><i class="fa-solid fa-box" aria-hidden="true"></i></div>
            <p style="color:var(--text-light);margin-bottom:1rem;">Vous n'avez pas encore passé de commande.</p>
            <a href="catalogue.php" class="btn btn-primary">Voir le catalogue</a>
        </div>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N° commande</th>
                    <th>Date</th>
                    <th>Articles</th>
                    <th>Total</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                <tr>
                    <td><strong>#<?= str_pad($cmd['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><?= date('d/m/Y H:i', strtotime($cmd['created_at'])) ?></td>
                    <td><?= $cmd['nb_articles'] ?> article<?= $cmd['nb_articles'] > 1 ? 's' : '' ?></td>
                    <td><strong><?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA</strong></td>
                    <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($cmd['adresse']) ?>">
                        <?= htmlspecialchars($cmd['adresse']) ?>
                    </td>
                    <td style="max-width:140px;"><?= htmlspecialchars($cmd['telephone'] ?? '') ?></td>
                    <td>
                        <?php
                        $badge_class = match($cmd['statut']) {
                            'Validée'   => 'badge-success',
                            'Annulée'   => 'badge-danger',
                            default     => 'badge-warning',
                        };
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= $cmd['statut'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
