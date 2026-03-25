<?php
// includes/config.php

// Détecte le protocole
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// On remonte depuis le fichier actuel jusqu'à la racine
$current_file = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$document_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

// Chemin relatif depuis la racine du serveur
$project_path = str_replace($document_root, '', dirname($current_file));

// Pour les fichiers dans des sous-dossiers (services/), on remonte
if (strpos($current_file, '/services/') !== false) {
    // On est dans un sous-dossier, on remonte d'un niveau
    $base_url = $protocol . "://" . $host . dirname($project_path);
} else {
    // On est à la racine
    $base_url = $protocol . "://" . $host . $project_path;
}

// Enlève le slash final s'il existe
$base_url = rtrim($base_url, '/');

// Si le base_url est vide, on est à la racine
if (empty($base_url) || $base_url === $protocol . "://" . $host) {
    $base_url = $protocol . "://" . $host;
}

// Fonction helper pour générer les URLs
// Fonction helper pour générer les URLs d'actifs
function asset($path) {
    // 1. Enlève tout slash initial de $path (ex: 'assets/css/style.css')
    $path = ltrim($path, '/');
    
    // 2. Retourne le chemin préfixé par un slash de la racine (ex: '/assets/css/style.css')
    return '/' . $path; 
    
    // Si votre projet est dans un sous-dossier (ex: /mon-projet/), utilisez :
    // return '/mon-projet/' . $path; 
}

// Fonction pour détecter la page active
function is_active($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page === $page) ? 'active' : '';
}
?>