<?php

namespace App\Models;

use App\Core\Database;

class Setting
{
    private static array $cache = [];

    public static function get(string $key, string $default = ''): string
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $db = Database::getInstance();
        $stmt = $db->query("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        $row = $stmt->fetch();
        $value = $row ? $row->setting_value : $default;
        self::$cache[$key] = $value;
        return $value;
    }

    public static function set(string $key, string $value): void
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)",
            [$key, $value]
        );
        self::$cache[$key] = $value;
    }

    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM settings ORDER BY id ASC");
        return $stmt->fetchAll();
    }
}
