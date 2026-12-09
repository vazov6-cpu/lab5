[README.md](https://github.com/user-attachments/files/36082941/README.md)
# Лабораторна робота №5 – серверна частина (PHP + БД)

## Структура
```
index.html, script.js          – front-end (лаба 4, переведений на власний API)
router.php                     – роутер для вбудованого сервера PHP
mycountries/v1.1/index.php     – контролер: обробка URL
mycountries/v1.1/src/Model.php – модель: SQL-запити
mycountries/v1.1/src/Database.php – підключення PDO
mycountries/v1.1/config.php    – вибір БД (sqlite / mysql)
mycountries/v1.1/.htaccess     – для Apache
db/mycountries.sql             – дамп БД (MySQL/SQLite)
db/mycountries.sqlite          – готова БД SQLite
```

## Запуск (найпростіше)
```
cd lab5
php -S localhost:80 router.php
```
Відкрити http://localhost/index.html

API:
- http://localhost/mycountries/v1.1/getcountrieslist
- http://localhost/mycountries/v1.1/getcountry/ukraine
- http://localhost/mycountries/v1.1/getcity/kyiv

## Запуск через XAMPP / OpenServer (Apache + MySQL)
1. Скопіювати папки `mycountries` та файли `index.html`, `script.js` у htdocs.
2. У phpMyAdmin створити БД `mycountries` (utf8mb4) і імпортувати `db/mycountries.sql`.
3. У `mycountries/v1.1/config.php` поставити `'driver' => 'mysql'` і вписати логін/пароль.
4. Увімкнути mod_rewrite (для .htaccess).
