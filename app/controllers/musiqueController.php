<?php
require_once __DIR__ . '/../models/musique.php';
require_once __DIR__ . '/../models/libraryModel.php';

// GET / et /musics : le catalogue
function musicsIndex(PDO $pdo): void {
    $estConnecte = isset($_SESSION['id_utilisateur']);

    render('musics/index', [
        'title'            => 'Catalogue',
        'musiques'         => getAllMusiques($pdo),
        'estConnecte'      => $estConnecte,
        // Musiques déjà dans la bibliothèque de l'utilisateur connecté
        'dansBibliotheque' => $estConnecte ? getLibraryIds($pdo, (int) $_SESSION['id_utilisateur']) : [],
    ]);
}

// GET /musics/{id} : la fiche d'une musique
function voirMusique(PDO $pdo, int $id): void {
    $musique = getMusiqueById($pdo, $id);
    if (!$musique) {
        http_response_code(404);
        echo "Cette musique n'existe pas";
        return;
    }

    $estConnecte = isset($_SESSION['id_utilisateur']);

    render('musics/show', [
        'title'            => $musique['titre'],
        'musique'          => $musique,
        'estConnecte'      => $estConnecte,
        'dansBibliotheque' => $estConnecte && in_array($id, getLibraryIds($pdo, (int) $_SESSION['id_utilisateur']), true),
    ]);
}

// GET + POST /musics/add : formulaire d'ajout au catalogue
function ajouterMusique(PDO $pdo): void {
    requireLogin();

    $erreurs = [];
    $titre = $auteur = $album = $minutes = $secondes = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre    = trim($_POST['titre'] ?? '');
        $auteur   = trim($_POST['auteur'] ?? '');
        $album    = trim($_POST['album'] ?? '');
        $minutes  = trim($_POST['minutes'] ?? '');
        $secondes = trim($_POST['secondes'] ?? '');

        if ($titre === '' || mb_strlen($titre) > 255) {
            $erreurs[] = 'Le titre est obligatoire (255 caractères max).';
        }
        if ($auteur === '' || mb_strlen($auteur) > 255) {
            $erreurs[] = "L'artiste est obligatoire (255 caractères max).";
        }
        if (mb_strlen($album) > 255) {
            $erreurs[] = "L'album fait 255 caractères max.";
        }
        if (!ctype_digit($minutes) || (int) $minutes > 999 || !ctype_digit($secondes) || (int) $secondes > 59) {
            $erreurs[] = 'La durée est invalide (minutes de 0 à 999, secondes de 0 à 59).';
        } elseif ((int) $minutes === 0 && (int) $secondes === 0) {
            $erreurs[] = 'La durée ne peut pas être nulle.';
        }

        if (empty($erreurs)) {
            $dureeSecondes = (int) $minutes * 60 + (int) $secondes;

            if (existeMusique($pdo, $titre, $auteur)) {
                $erreurs[] = 'Cette musique existe déjà.';
            } else {
                $id = addMusique($pdo, $titre, $auteur, $dureeSecondes, $album ?: null);
                setFlash('Musique ajoutée au catalogue.');
                redirect('/musics/' . $id);
            }
        }
    }

    render('musics/ajouter_musique', [
        'title'   => 'Ajouter une musique',
        'erreurs' => $erreurs,
        'titre'   => $titre,
        'auteur'  => $auteur,
        'album'    => $album,
        'minutes'  => $minutes,
        'secondes' => $secondes,
    ]);
}