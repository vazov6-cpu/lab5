<?php
// Налаштування підключення до БД.
// 'sqlite' – працює "з коробки" (файл ../../db/mycountries.sqlite)
// 'mysql'  – імпортуйте db/mycountries.sql у MySQL і впишіть дані нижче
return [
    'driver'  => 'sqlite',
    'sqlite'  => __DIR__ . '/../../db/mycountries.sqlite',
    'mysql'   => [
        'host' => 'localhost',
        'name' => 'mycountries',
        'user' => 'root',
        'pass' => '',
    ],
];
