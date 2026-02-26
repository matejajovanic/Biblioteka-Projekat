<?php

namespace App\Models;

use App\Core\Database;

class Review
{
    public static function getByBook(int $bookId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT r.*, u.first_name, u.last_name
             FROM reviews r JOIN users u ON r.user_id = u.id
             WHERE r.book_id = ? ORDER BY r.created_at DESC",
            [$bookId]
        );
        return $stmt->fetchAll();
    }

    public static function create(int $userId, int $bookId, int $rating, ?string $comment): void
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO reviews (user_id, book_id, rating, comment)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)",
            [$userId, $bookId, $rating, $comment]
        );
    }

    public static function delete(int $id, int $userId): void
    {
        $db = Database::getInstance();
        $db->query("DELETE FROM reviews WHERE id = ? AND user_id = ?", [$id, $userId]);
    }

    public static function hasReviewed(int $userId, int $bookId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM reviews WHERE user_id = ? AND book_id = ?",
            [$userId, $bookId]
        );
        return (int)$stmt->fetch()->cnt > 0;
    }
}
