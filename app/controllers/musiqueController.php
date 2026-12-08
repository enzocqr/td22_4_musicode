<?php
require_once __DIR__ . '/../models/musique.php';

function musicsIndex(PDO $pdo): void {
    $musiques = getAllMusiques($pdo);
    require __DIR__ . '/../views/musics/index.php';
}

function voirMusique(PDO $pdo,int $id): void {
    $musiques=getMusiqueById($pdo,$id);
    if (getMusiqueById($pdo,$id)!=true) {
        echo "Cette musique n'existe pas";
    }
    require __DIR__ . '/../views/musics/show.php'; //modifier si jamais la vu qui permet de voir un détail ne se nomme mais show
}


function ajouterMusique(PDO $pdo) : void {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $erreurs = [];
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre  = trim($_POST['titre'] ?? '');
            $auteur = trim($_POST['auteur'] ?? '');
            $duree  = (int) trim($_POST['duree'] ?? 0);
            
            $album = trim($_POST['album'] ?? '');
            // 3. valider : champs vides ? trop longs ? durée au format mm:ss ?
            
            //    existeMusique() → si true, ajouter une erreur
    
            // 4. si $erreurs est vide :
            //    addMusique(...) puis header('Location: ...') et exit
        }
    
        // 5. afficher la vue du formulaire (avec les erreurs s'il y en a)
        require __DIR__ . '/../views/musics/ajouter_musique.php';
    }

}


?>