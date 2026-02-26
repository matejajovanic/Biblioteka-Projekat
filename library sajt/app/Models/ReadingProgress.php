<?php

namespace App\Models;

use App\Core\Database;

class ReadingProgress
{
    public static function getByUser(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT rp.*, b.title, b.author, b.cover_image, b.page_count
             FROM reading_progress rp
             JOIN books b ON rp.book_id = b.id
             WHERE rp.user_id = ?
             ORDER BY rp.updated_at DESC",
            [$userId]
        );
        return $stmt->fetchAll();
    }

    public static function get(int $userId, int $bookId): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT * FROM reading_progress WHERE user_id = ? AND book_id = ?",
            [$userId, $bookId]
        );
        return $stmt->fetch() ?: null;
    }

    public static function upsert(int $userId, int $bookId, array $data): void
    {
        $db = Database::getInstance();
        $existing = self::get($userId, $bookId);

        if ($existing) {
            $sql = "UPDATE reading_progress SET current_page = ?, status = ?, notes = ?";
            $params = [$data['current_page'], $data['status'], $data['notes'] ?? null];

            if ($data['status'] === 'completed') {
                $sql .= ", completed_at = NOW()";
            }
            $sql .= " WHERE user_id = ? AND book_id = ?";
            $params[] = $userId;
            $params[] = $bookId;
            $db->query($sql, $params);
        } else {
            $db->query(
                "INSERT INTO reading_progress (user_id, book_id, current_page, total_pages, status, notes)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [$userId, $bookId, $data['current_page'], $data['total_pages'] ?? 0, $data['status'], $data['notes'] ?? null]
            );
        }
    }

    public static function delete(int $userId, int $bookId): void
    {
        $db = Database::getInstance();
        $db->query("DELETE FROM reading_progress WHERE user_id = ? AND book_id = ?", [$userId, $bookId]);
    }
}
