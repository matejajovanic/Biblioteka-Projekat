<?php

namespace App\Models;

use App\Core\Database;

class Message
{
    public static function send(int $senderId, ?int $receiverId, string $message, ?string $subject = null, ?int $parentId = null): int
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO messages (sender_id, receiver_id, message, subject, parent_id)
             VALUES (?, ?, ?, ?, ?)",
            [$senderId, $receiverId, $message, $subject, $parentId]
        );
        return (int)$db->lastInsertId();
    }

    public static function getConversationsForUser(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT m.*,
                    s.first_name as sender_name, s.last_name as sender_lastname, s.role as sender_role,
                    r.first_name as receiver_name, r.last_name as receiver_lastname
             FROM messages m
             JOIN users s ON m.sender_id = s.id
             LEFT JOIN users r ON m.receiver_id = r.id
             WHERE (m.sender_id = ? OR m.receiver_id = ?) AND m.parent_id IS NULL
             ORDER BY m.created_at DESC",
            [$userId, $userId]
        );
        return $stmt->fetchAll();
    }

    public static function getThread(int $messageId): array
    {
        $db = Database::getInstance();

        // Get parent
        $parent = $db->query(
            "SELECT m.*, u.first_name, u.last_name, u.role
             FROM messages m JOIN users u ON m.sender_id = u.id
             WHERE m.id = ?", [$messageId]
        )->fetch();

        // Get replies
        $replies = $db->query(
            "SELECT m.*, u.first_name, u.last_name, u.role
             FROM messages m JOIN users u ON m.sender_id = u.id
             WHERE m.parent_id = ?
             ORDER BY m.created_at ASC", [$messageId]
        )->fetchAll();

        return ['parent' => $parent, 'replies' => $replies];
    }

    public static function getUnreadForLibrarians(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT m.*, u.first_name, u.last_name, u.email
             FROM messages m
             JOIN users u ON m.sender_id = u.id
             WHERE m.receiver_id IS NULL AND m.parent_id IS NULL AND m.is_read = 0
             ORDER BY m.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public static function getAllForLibrarians(int $page = 1, int $perPage = 20): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->query(
            "SELECT COUNT(*) as total FROM messages WHERE parent_id IS NULL AND (receiver_id IS NULL OR receiver_id IN (SELECT id FROM users WHERE role IN ('librarian', 'admin')))"
        );
        $total = $countStmt->fetch()->total;

        $stmt = $db->query(
            "SELECT m.*, u.first_name, u.last_name, u.email
             FROM messages m JOIN users u ON m.sender_id = u.id
             WHERE m.parent_id IS NULL AND (m.receiver_id IS NULL OR m.receiver_id IN (SELECT id FROM users WHERE role IN ('librarian', 'admin')))
             ORDER BY m.created_at DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        return ['messages' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function markAsRead(int $id): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE messages SET is_read = 1 WHERE id = ?", [$id]);
    }

    public static function countUnreadForUser(int $userId): int
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM messages WHERE receiver_id = ? AND is_read = 0",
            [$userId]
        );
        return (int)$stmt->fetch()->cnt;
    }

    public static function countUnreadForLibrarians(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM messages WHERE receiver_id IS NULL AND parent_id IS NULL AND is_read = 0"
        );
        return (int)$stmt->fetch()->cnt;
    }

    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM messages WHERE id = ?", [$id]);
        return $stmt->fetch() ?: null;
    }
}
