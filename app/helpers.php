<?php
function redirect($path) {
header('Location: ' . $_ENV['BASE_PATH'] . $path);
exit;
}

function requireLogin() {
    if (!isset($_SESSION['id_utilisateur'])) {
    redirect('/login');
    }
    }