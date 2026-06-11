<?php
// auth/logout.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Détruire toutes les données de session
$_SESSION = [];
session_destroy();

// Rediriger vers l'accueil
header('Location: ../index.php');
exit;
