<?php
// Роутер для вбудованого сервера PHP: php -S localhost:80 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($path, '/mycountries/v1.1/') === 0) {
    require __DIR__ . '/mycountries/v1.1/index.php';
    return true;
}
return false; // решту (html/js) віддає сам сервер
