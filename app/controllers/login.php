<?php

require __DIR__ . '/../models/userModel.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errors[] = "L'email est obligatoire pour se connecter";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }

    if ($password === '') {
        $errors[] = "Le mot de passe est obligatoire pour se connecter";
    }
    if (empty($errors)) {
        $user = findUserByEmail($pdo, $email);

        if ($user and password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
            redirect('/library');
        } else {
            $errors[] = "Email ou mot de passe incorecte";
        }
    }

    
}


$title = 'Connexion';
ob_start();
require __DIR__ . '/../views/login.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
