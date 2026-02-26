<?php

namespace App\Models;

use App\Core\Database;

class Location
{
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM locations ORDER BY floor, sector, shelf");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM locations WHERE id = ?", [$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getByFloor(int $floor): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM locations WHERE floor = ? ORDER BY sector, shelf", [$floor]);
        return $stmt->fetchAll();
    }

    public static function getFloors(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT DISTINCT floor FROM locations ORDER BY floor");
        return $stmt->fetchAll();
    }

    public static function getForBook(int $bookId): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT l.* FROM locations l JOIN books b ON b.location_id = l.id WHERE b.id = ?",
            [$bookId]
        );
        return $stmt->fetch() ?: null;
    }
}
