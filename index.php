<?php
// Контролер / маршрутизатор API: /mycountries/v1.1/...
require_once __DIR__ . '/src/Model.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // дозволяємо запити з front-end (CORS)
header('Access-Control-Allow-Methods: GET, OPTIONS');

function respond(int $code, $data): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    respond(204, null);
}

// Частина шляху після "v1.1/"
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pos = strpos($path, 'v1.1/');
$route = $pos === false ? '' : substr($path, $pos + 5);
$parts = array_values(array_filter(explode('/', $route), 'strlen'));
$action = $parts[0] ?? '';
$param = isset($parts[1]) ? strtolower(urldecode($parts[1])) : '';

try {
    switch ($action) {
        case 'getcountrieslist':
            respond(200, Model::countriesList());

        case 'getcountry':
            if ($param === '') {
                respond(400, ['error' => 'Вкажіть країну: /getcountry/ukraine']);
            }
            $c = Model::country($param);
            $c ? respond(200, $c) : respond(404, ['error' => "Країну '$param' не знайдено"]);

        case 'getcity':
            if ($param === '') {
                respond(400, ['error' => 'Вкажіть місто: /getcity/kyiv']);
            }
            $c = Model::city($param);
            $c ? respond(200, $c) : respond(404, ['error' => "Місто '$param' не знайдено"]);

        default:
            respond(404, ['error' => 'Невідомий маршрут', 'routes' => [
                '/mycountries/v1.1/getcountrieslist',
                '/mycountries/v1.1/getcountry/:countryname',
                '/mycountries/v1.1/getcity/:cityname',
            ]]);
    }
} catch (Throwable $e) {
    respond(500, ['error' => 'Помилка сервера', 'details' => $e->getMessage()]);
}
