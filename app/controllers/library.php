<?php
requireLogin();

$idUtilisateur = $_SESSION['id_utilisateur']; 

$title = 'Ma bibliothèque';

ob_start();
require __DIR__ . '/../views/library.php';
$content = ob_get_clean();

require __DIR__ . '/../views/layout/main.php';