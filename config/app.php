<?php
// config/app.php — Configuration d'application légère
// Réglez `BASE_URL` si le site est déployé dans un sous-dossier, ex: '/agri-shop/'.
// Par défaut, la valeur est '/' (racine du domaine). Changez-la si nécessaire.

if (!defined('BASE_URL')) {
    // Tenter d'auto-détecter le chemin public depuis DOCUMENT_ROOT
    $docRoot = '';
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
    }

    $projectRoot = rtrim(str_replace('\\', '/', realpath(__DIR__ . '/..')), '/');

    $base = '/';
    if ($docRoot !== '' && strpos($projectRoot, $docRoot) === 0) {
        $base = substr($projectRoot, strlen($docRoot));
        $base = '/' . trim($base, '/') . '/';
        if ($base === '//') $base = '/';
    }

    define('BASE_URL', $base);
}

// Mode debug : mettre à `true` pour afficher les erreurs (ne pas activer en production)
if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', false);
}
