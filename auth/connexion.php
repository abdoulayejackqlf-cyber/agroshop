<?php
// auth/connexion.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['is_admin'] = $user['is_admin'];

            if ($user['is_admin'] == 1) {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    }
}

$page_title = 'Connexion';
require_once '../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <h2>Se connecter</h2>
        <p class="auth-subtitle">Accédez à votre espace AgriShop.</p>

        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['succes'])): ?>
            <div class="alert alert-success">Votre commande a été enregistrée avec succès !</div>
        <?php endif; ?>

        <form method="POST" action="" data-validate>
            <div class="form-group">
                <label for="email">Adresse e-mail *</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="exemple@mail.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <span class="form-error"></span>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe *</label>
                <input type="password" id="password" name="password"
                       class="form-control" placeholder="••••••••" required>
                <span class="form-error"></span>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                Se connecter
            </button>
        </form>

        <p style="text-align:center;margin-top:1.2rem;font-size:.88rem;color:var(--text-light);">
            Pas encore de compte ? <a href="inscription.php">S'inscrire gratuitement</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
