<?php
// public/index.php
declare(strict_types=1);
file_put_contents(__DIR__ . '/../logs/requests.log', date('c') . ' ' . $_SERVER['REQUEST_METHOD'] . ' ' . ($_SERVER['REQUEST_URI'] ?? '') . PHP_EOL, FILE_APPEND);
require_once __DIR__ . '/../vendor/autoload.php';

$allowedOrigins = [
    'http://localhost:3000',
    'http://127.0.0.1:3000',
    'http://localhost:5500', // если используешь Live Server и т.п.
    'http://127.0.0.1:5500'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
// Если хочешь максимально просто для разработки, раскомментируй:
// header('Access-Control-Allow-Origin: *');

if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: {$origin}");
    // если фронтенд использует куки/credentials, включи:
     header('Access-Control-Allow-Credentials: true');
} else {
    // Для dev можно временно разрешить все:
    header('Access-Control-Allow-Origin: *');
}

// Какие заголовки и методы разрешены
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With, Authorization');
header('Access-Control-Max-Age: 86400'); // кеширование preflight в секундах

// Если это preflight OPTIONS — ответим сразу и выйдем
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

use App\Http\Request;
use App\Http\Response;
use App\Controllers\PhoneController;


$allowedOrigins = ['http://localhost:3000', 'http://127.0.0.1:3000'];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
} else {

}
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


if ($path === '/api/phone' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $req = Request::fromGlobals();
    $controller = new PhoneController();
    $resp = $controller->validate($req);
    $resp->send();
    exit;
}

// fallback — 404
$response = new Response(404, ['Content-Type' => 'application/json'], json_encode([
    'success' => false,
    'error' => 'Not Found'
]));
$response->send();
