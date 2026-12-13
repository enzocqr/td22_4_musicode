<?php
requireLogin();
require __DIR__ . '/../models/userModel.php';

$errors = [];
$success = '';
$id = $_SESSION['id_utilisateur'];

$user = findUserById($pdo, $id);
$nom = $user['nom_utilisateur'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom === '') {
        $errors[] = "Le nom est obligatoire";
    } elseif (mb_strlen($nom) > 50) {
        $errors[] = "Le nom ne doit pas dépasser 50 caractères";
    }

    if ($email === '') {
        $errors[] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    } else {
        $autre = findUserByEmail($pdo, $email);
        if ($autre and $autre['id_utilisateur'] != $id) {
            $errors[] = "Cet email est déjà utilisé";
        }
    }

    if ($password !== '' and mb_strlen($password) < 8) {
        $errors[] = "Le mot de passe doit faire au moins 8 caractères";
    }

    if (empty($errors)) {
        updateUser($pdo, $id, $nom, $email);

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            updatePassword($pdo, $id, $hash);
        }

        $success = "Ton compte a bien été modifié";
    }
}

$title = 'Mon compte';
ob_start();
require __DIR__ . '/../views/account.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
