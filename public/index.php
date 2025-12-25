<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);
$endpoint = end($uri);

// Router Baru
if ($endpoint == 'pasien') {
    $controller = new \Controllers\PasienController();
    echo json_encode($controller->getAll());
} else {
    echo json_encode(["success" => false, "message" => "Endpoint tidak ditemukan"]);
}