<?php
// Підключення до БД через PDO (один екземпляр на запит)
class Database
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $cfg = require __DIR__ . '/../config.php';
            if ($cfg['driver'] === 'mysql') {
                $m = $cfg['mysql'];
                $dsn = "mysql:host={$m['host']};dbname={$m['name']};charset=utf8mb4";
                self::$pdo = new PDO($dsn, $m['user'], $m['pass']);
            } else {
                self::$pdo = new PDO('sqlite:' . $cfg['sqlite']);
            }
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$pdo;
    }
}
