<?php
require_once __DIR__ . '/../models/musique.php';

function musicsIndex(PDO $pdo): void {
    $musiques = getAllMusiques($pdo);
    require __DIR__ . '/../views/musics/index.php';
}

function voirMusique(PDO $pdo, int $id): void {
    $musique = getMusiqueById($pdo, $id);
    if (!$musique) {
        http_response_code(404);
        echo "Cette musique n'existe pas";
        return;
    }
    require __DIR__ . '/../views/musics/show.php'; // modifier si la vue détail ne se nomme pas show
}

function ajouterMusique(PDO $pdo): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre  = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        $duree  = trim($_POST['duree'] ?? '');
        $album  = trim($_POST['album'] ?? '');

        if ($titre === '' || mb_strlen($titre) > 255) {
            $erreurs[] = 'Le titre est obligatoire (255 caractères max).';
        }
        if ($auteur === '' || mb_strlen($auteur) > 255) {
            $erreurs[] = "L'auteur est obligatoire (255 caractères max).";
        }
        if (mb_strlen($album) > 255) {
            $erreurs[] = "L'album fait 255 caractères max.";
        }
        if (!preg_match('/^(\d{1,3}):([0-5]\d)$/', $duree, $matches)) {
            $erreurs[] = 'La durée doit être au format mm:ss.';
        }

        if (empty($erreurs)) {
            $dureeSecondes = (int)$matches[1] * 60 + (int)$matches[2];

            if (existeMusique($pdo, $titre, $auteur)) {
                $erreurs[] = 'Cette musique existe déjà.';
            } else {
                $id = addMusique($pdo, $titre, $auteur, $dureeSecondes, $album ?: null);
                header('Location: /musics/' . $id);
                exit;
            }
        }
    }

    require __DIR__ . '/../views/musics/ajouter_musique.php';
}