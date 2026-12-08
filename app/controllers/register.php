<?php
require __DIR__ . '/../models/userModel.php';
$errors = [];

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
    } elseif (findUserByEmail($pdo, $email)) {
        $errors[] = "Cet email est déjà utilisé";
    }

    if ($password === '') {
        $errors[] = "Le mot de passe est obligatoire";
    } else if (mb_strlen($password) < 8) {
        $errors[] = "le mot de passe doit faire au moins 8 caractères";
    }


    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        createUser($pdo, $nom, $email, $hash);
        redirect('/login');
        exit;
    }
}
$title = 'Inscription';
ob_start();
require __DIR__ . '/../views/register.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
