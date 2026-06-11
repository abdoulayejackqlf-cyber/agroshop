<?php
// auth/inscription.php
require_once '../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$erreurs = [];
$succes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom']   ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password']   ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    // Validation serveur
    if (empty($nom))    $erreurs[] = 'Le nom est obligatoire.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }
    if (strlen($password) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($password !== $confirm) {
        $erreurs[] = 'Les mots de passe ne correspondent pas.';
    }

    if (empty($erreurs)) {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $erreurs[] = 'Cet e-mail est déjà utilisé. Veuillez vous connecter.';
        } else {
            // Hacher le mot de passe et insérer
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (nom, email, password) VALUES (:nom, :email, :password)'
            );
            $stmt->execute([':nom' => $nom, ':email' => $email, ':password' => $hash]);
            $succes = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        }
    }
}

$page_title = 'Inscription';
require_once '../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <h2>Créer un compte</h2>
        <p class="auth-subtitle">Rejoignez AgriShop et commandez vos produits locaux.</p>

        <?php if ($succes): ?>
            <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
            <a href="connexion.php" class="btn btn-primary" style="width:100%;justify-content:center;">Se connecter</a>
        <?php else: ?>
            <?php foreach ($erreurs as $err): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>

            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" class="form-control"
                           placeholder="Ex : Fatou Diallo" required
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                    <span class="form-error"></span>
                </div>
                <div class="form-group">
                    <label for="email">Adresse e-mail *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="exemple@mail.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    <span class="form-error"></span>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe * (min. 8 caractères)</label>
                    <input type="password" id="password" name="password"
                           class="form-control" placeholder="••••••••" required>
                    <span class="form-error"></span>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Confirmer le mot de passe *</label>
                    <input type="password" id="password_confirm" name="password_confirm"
                           class="form-control" placeholder="••••••••" required>
                    <span class="form-error"></span>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    Créer mon compte
                </button>
            </form>

            <p style="text-align:center;margin-top:1.2rem;font-size:.88rem;color:var(--text-light);">
                Déjà un compte ? <a href="connexion.php">Se connecter</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
