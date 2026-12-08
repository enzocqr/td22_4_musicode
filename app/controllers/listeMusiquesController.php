<?php
require_once __DIR__ . '/../models/musique.php';

$musiques = getAllMusiques($pdo);

$dansBibliotheque = [];
if (isset($_SESSION['id_utilisateur'])) {
    $dansBibliotheque = getIdsBibliotheque($pdo, $_SESSION['id_utilisateur']);
}

$title = 'Catalogue';
ob_start();
require __DIR__ . '/../views/liste_musiques.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
