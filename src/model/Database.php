<?php
declare (strict_types = 1);
namespace Unc\Model;

use PDO;

class Database
{
    private static $db = null;

    public static function getDb(): PDO
    {
        if (self::$db === null) {
            self::$db = new PDO(
                'mysql:host=' . self::env('DB_HOST', 'localhost') . ';dbname=' . self::env('DB_NAME', 'unc') . ';charset=utf8mb4',
                self::env('DB_USER', 'root'),
                self::env('DB_PASSWORD', '')
            );
        }

        return self::$db;
    }

    /**
     * Lit une variable d'environnement avec une valeur par défaut
     */
    private static function env(string $key, string $default): string
    {
        $value = getenv($key);
        return ($value === false || $value === '') ? $default : $value;
    }
}
