<?php
require_once __DIR__ . '/Database.php';

// Модель: усі SQL-запити
class Model
{
    // Список країн для випадаючого списку
    public static function countriesList(): array
    {
        $rows = Database::get()->query(
            'SELECT id, alias, name FROM countries ORDER BY name'
        )->fetchAll();
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
        }
        return $rows;
    }

    // Інформація про країну за аліасом. Структура схожа на restcountries (сумісна з front-end)
    public static function country(string $alias): ?array
    {
        $db = Database::get();
        $st = $db->prepare('SELECT * FROM countries WHERE alias = ?');
        $st->execute([$alias]);
        $c = $st->fetch();
        if (!$c) {
            return null;
        }

        $st = $db->prepare('SELECT code, name FROM country_languages WHERE country_id = ?');
        $st->execute([$c['id']]);
        $languages = [];
        foreach ($st->fetchAll() as $l) {
            $languages[$l['code']] = $l['name'];
        }

        $st = $db->prepare('SELECT code, name, symbol FROM country_currencies WHERE country_id = ?');
        $st->execute([$c['id']]);
        $currencies = [];
        foreach ($st->fetchAll() as $cur) {
            $currencies[$cur['code']] = ['name' => $cur['name'], 'symbol' => $cur['symbol']];
        }

        return [
            'id'         => (int)$c['id'],
            'alias'      => $c['alias'],
            'name'       => ['common' => $c['name'], 'official' => $c['official_name']],
            'cca2'       => $c['cca2'],
            'cca3'       => $c['cca3'],
            'capital'    => $c['capital'] !== null && $c['capital'] !== '' ? explode(', ', $c['capital']) : [],
            'region'     => $c['region'],
            'subregion'  => $c['subregion'],
            'population' => $c['population'] !== null ? (int)$c['population'] : null,
            'area'       => $c['area'] !== null ? (float)$c['area'] : null,
            'languages'  => (object)$languages,
            'currencies' => (object)$currencies,
        ];
    }

    // Інформація про місто за аліасом
    public static function city(string $alias): ?array
    {
        $st = Database::get()->prepare(
            'SELECT ci.id, ci.alias, ci.name, ci.population, ci.is_capital,
                    co.name AS country, co.alias AS country_alias
             FROM cities ci JOIN countries co ON co.id = ci.country_id
             WHERE ci.alias = ?'
        );
        $st->execute([$alias]);
        $r = $st->fetch();
        if (!$r) {
            return null;
        }
        $r['id'] = (int)$r['id'];
        $r['population'] = $r['population'] !== null ? (int)$r['population'] : null;
        $r['is_capital'] = (bool)$r['is_capital'];
        return $r;
    }
}
