<?php
session_start();

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();    

$pdo = new PDO(
    'mysql:host=' . $_ENV['BDD_HOST'] . ';dbname=' . $_ENV['BDD_NAME'] . ';charset=utf8mb4',
    $_ENV['BDD_USER'],
    $_ENV['BDD_PASSWORD'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

require __DIR__ . '/app/helpers.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = substr($uri, strlen($_ENV['BASE_PATH'] ?? ''));
if ($uri === '') {
    $uri = '/';
}

$controllers = __DIR__ . '/app/controllers/';

require $controllers . 'musiqueController.php';

$routes = [
    '/login' => 'login.php',
    '/register' => 'register.php',
    '/logout' => 'logout.php',
    '/account' => 'account.php',
    '/library' => 'library.php',
];

if ($uri === '/' || $uri === '/musics') {
    musicsIndex($pdo);
} elseif ($uri === '/musics/add') {
    ajouterMusique($pdo);
} elseif (preg_match('#^/musics/(\d+)$#', $uri, $matches)) {
    voirMusique($pdo, (int) $matches[1]);
} elseif (isset($routes[$uri])) {
    require $controllers . $routes[$uri];
} else {
    http_response_code(404);
    echo 'Page introuvable';
}