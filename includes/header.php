<?php
// includes/header.php
// En-tête commun à toutes les pages

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calcul du nombre d'articles dans le panier
$nb_panier = 0;
if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $nb_panier += $item['quantite'];
    }
}

// Chemin relatif vers la racine (utile pour les sous-dossiers)
$root = '';
// Charger la config applicative si présente (permets de définir BASE_URL)
$appConfig = __DIR__ . '/../config/app.php';
if (file_exists($appConfig)) {
    require_once $appConfig;
}

// Utiliser BASE_URL si défini, sinon fallback relatif existant
if (defined('BASE_URL') && BASE_URL !== null) {
    $root = BASE_URL;
} else {
    if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ||
        strpos($_SERVER['PHP_SELF'], '/client/') !== false ||
        strpos($_SERVER['PHP_SELF'], '/auth/') !== false) {
        $root = '../';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | AgriShop' : 'AgriShop – Produits Agricoles Locaux' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome : icônes professionnelles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= $root ?>index.php" class="logo">
            <img src="<?= $root ?>assets/images/logo.png" alt="AgriShop" class="logo-img logo-icon">
            <span class="logo-text">Agri<strong>Shop</strong></span>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?= $root ?>index.php">Accueil</a>
            <a href="<?= $root ?>client/catalogue.php">Catalogue</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $root ?>client/mes_commandes.php">Mes commandes</a>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                    <a href="<?= $root ?>admin/dashboard.php" class="nav-admin">Administration</a>
                <?php endif; ?>
                <a href="<?= $root ?>auth/logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="<?= $root ?>auth/connexion.php">Connexion</a>
                <a href="<?= $root ?>auth/inscription.php">Inscription</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <a href="<?= $root ?>client/panier.php" class="cart-btn" aria-label="Voir le panier">
                <i class="cart-icon fa-solid fa-cart-shopping" aria-hidden="true"></i>
                <span class="cart-count" id="cartCount"><?= $nb_panier ?></span>
            </a>
            <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main class="site-main">
