<?php
require_once __DIR__ . '/../models/musique.php';

$musique = getMusiqueById($pdo, $id);
if (!$musique) {
    http_response_code(404);
    echo "Cette musique n'existe pas";
    return;
}

$title = htmlspecialchars($musique['titre']);
ob_start();
require __DIR__ . '/../views/musique.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
