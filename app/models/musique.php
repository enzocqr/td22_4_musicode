<?php
function getAllMusiques(PDO $pdo): array {
    return $pdo->query('SELECT * FROM Musique ORDER BY titre')->fetchAll();
}

function getMusiqueById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare('SELECT * FROM Musique WHERE id_musique = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function existeMusique(PDO $pdo, string $titre, string $auteur): bool {
    $stmt = $pdo->prepare('SELECT 1 FROM Musique WHERE titre = ? AND auteur = ? LIMIT 1');
    $stmt->execute([trim($titre), trim($auteur)]);
    return (bool) $stmt->fetch();
}

function addMusique(PDO $pdo, string $titre, string $auteur, int $duree, ?string $album): int {
    $stmt = $pdo->prepare('INSERT INTO Musique (titre, auteur, duree, album) VALUES (?, ?, ?, ?)');
    $stmt->execute([$titre, $auteur, $duree, $album]);
    return (int) $pdo->lastInsertId();
}

function getIdsBibliotheque(PDO $pdo, int $idUtilisateur): array {
    $stmt = $pdo->prepare('SELECT id_musique FROM Avoir WHERE id_utilisateur = ?');
    $stmt->execute([$idUtilisateur]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
