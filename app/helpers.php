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

// 354 secondes -> 05'54"
function formatDuree(int $secondes): string {
    return sprintf("%02d'%02d\"", intdiv($secondes, 60), $secondes % 60);
}

// Affiche une vue (ex : 'musics/index') dans le layout principal
function render(string $view, array $data = []): void {
    global $uri; // utilisé par le header pour souligner la page courante
    extract($data);
    ob_start();
    require __DIR__ . '/views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/views/layout/main.php';
}

// Message flash : stocké en session, affiché une seule fois sur la page suivante
function setFlash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}