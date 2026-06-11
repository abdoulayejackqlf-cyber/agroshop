<?php
// config/db.php – Connexion PDO sécurisée
// Modifiez DB_USER et DB_PASS selon votre configuration XAMPP/WAMP

define('DB_HOST', 'localhost');
define('DB_NAME', 'agrishop');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // En production, ne jamais afficher le message d'erreur
    if (defined('APP_DEBUG') && APP_DEBUG) {
        die('Erreur de connexion à la base de données : ' . $e->getMessage());
    }
    die('Erreur de connexion à la base de données. Veuillez réessayer plus tard.');
}
