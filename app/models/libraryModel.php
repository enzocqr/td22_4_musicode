<?php
function getLibrary($pdo, $idUser) {
$stmt = $pdo->prepare('SELECT Musique.*, Avoir.note FROM Avoir JOIN Musique ON Musique.id_musique = Avoir.id_musique WHERE Avoir.id_utilisateur = ?');
$stmt->execute([$idUser]);
return $stmt->fetchAll();
}

function removeFromLibrary($pdo,$idUser,$idMusique){
    $stmt=$pdo->prepare('DELETE FROM Avoir WHERE Avoir.id_utilisateur=? AND Avoir.id_musique=?' );
    $stmt->execute([$idUser,$idMusique]);
  
}

function setNote($pdo,$idUser,$idMusique,$note){
    $stmt=$pdo->prepare('UPDATE Avoir SET note= ? WHERE id_utilisateur=? AND id_musique=?');
    $stmt->execute([$note,$idUser,$idMusique]);
}

function addToLibrary($pdo, $idUser, $idMusique) {
    $stmt = $pdo->prepare('INSERT IGNORE INTO Avoir (id_utilisateur, id_musique) VALUES (?, ?)');
    $stmt->execute([$idUser, $idMusique]);
    }

// Liste des id_musique déjà dans la bibliothèque (pour le catalogue)
function getLibraryIds(PDO $pdo, int $idUtilisateur): array {
    $stmt = $pdo->prepare('SELECT id_musique FROM Avoir WHERE id_utilisateur = ?');
    $stmt->execute([$idUtilisateur]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}