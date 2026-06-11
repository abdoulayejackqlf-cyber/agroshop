<?php
// update_categories.php — normaliser les noms des catégories
require_once __DIR__ . '/config/db.php';

$updates = [
    1 => 'Céréales',
    2 => 'Légumes',
    3 => 'Fruits',
    4 => 'Légumineuses',
    5 => 'Épices & Condiments',
];

foreach ($updates as $id => $nom) {
    $stmt = $pdo->prepare('UPDATE categories SET nom = :nom WHERE id = :id');
    $stmt->execute([':nom' => $nom, ':id' => $id]);
}

$rows = $pdo->query('SELECT id, nom FROM categories ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo $r['id'] . " | " . $r['nom'] . PHP_EOL;
}

echo "DONE\n";
