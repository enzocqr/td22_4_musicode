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


function ajouterMusique(PDO $pdo, string $titre, string $auteur, int $duree, ?string $album) : void {
    $musiques = addMusique($pdo,$titre,  $auteur,  $duree, $album);
    require __DIR__ . '/../views/musics/ajouter_musique.php';//pareil modifier

}

?>