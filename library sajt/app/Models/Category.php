<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM categories WHERE id = ?", [$id]);
        return $stmt->fetch() ?: null;
    }
}
