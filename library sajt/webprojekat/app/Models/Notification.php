<?php

namespace App\Models;

use App\Core\Database;

class Notification
{
    public static function create(int $userId, string $title, string $message, string $type = 'general'): void
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)",
            [$userId, $title, $message, $type]
        );
    }

    public static function getByUser(int $userId, int $limit = 20): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
        return $stmt->fetchAll();
    }

    public static function markAsRead(int $id, int $userId): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?", [$id, $userId]);
    }

    public static function notifyAllMembers(string $title, string $message, string $type = 'general'): void
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT id FROM users WHERE role = 'user' AND is_active = 1");
        $members = $stmt->fetchAll();

        foreach ($members as $member) {
            $db->query(
                "INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)",
                [$member->id, $title, $message, $type]
            );
        }
    }

    public static function countUnread(int $userId): int
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int)$stmt->fetch()->cnt;
    }
}
