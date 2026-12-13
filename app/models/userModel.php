<?php
function findUserByEmail($pdo, $email)
{
    $stmt = $pdo->prepare('SELECT * FROM Utilisateur WHERE email = ?');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function createUser($pdo, $nom, $email, $hash)
{
    $stmt = $pdo->prepare('INSERT INTO Utilisateur(nom_utilisateur,email,mot_de_passe) VALUES (?,?,?)  ');
    $stmt->execute([$nom, $email, $hash]);
}

function findUserById($pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM Utilisateur WHERE id_utilisateur = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function updateUser($pdo, $id, $nom, $email)
{
    $stmt = $pdo->prepare('UPDATE Utilisateur SET nom_utilisateur = ?, email = ? WHERE id_utilisateur = ?');
    $stmt->execute([$nom, $email, $id]);
}

function updatePassword($pdo, $id, $hash)
{
    $stmt = $pdo->prepare('UPDATE Utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?');
    $stmt->execute([$hash, $id]);
}



?>