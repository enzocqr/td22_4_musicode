<?php
session_start();

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();    

$pdo = new PDO(
    'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=utf8mb4',
    $_ENV['DB_USER'],
    $_ENV['DB_PASS'],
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

$routes = [
    '/' => 'musics.php',
    '/musics' => 'musics.php',
    '/login' => 'login.php',
    '/register' => 'register.php',
    '/logout' => 'logout.php',
    '/account' => 'account.php',
    '/library' => 'library.php',
    '/accueil' => 'accueil.php',
];

if (isset($routes[$uri])) {
    require $controllers . $routes[$uri];
} elseif (preg_match('#^/musics/(\d+)$#', $uri, $matches)) {
    $id = (int) $matches[1];
    require $controllers . 'music.php';
} else {
    http_response_code(404);
    echo 'Page introuvable';
}