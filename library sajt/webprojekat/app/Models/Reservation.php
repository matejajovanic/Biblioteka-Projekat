<?php

namespace App\Models;

use App\Core\Database;

class Reservation
{
    public static function create(int $userId, int $bookId): int
    {
        $db = Database::getInstance();
        $expiryDays = Setting::get('reservation_expiry_days', 3);
        $db->query(
            "INSERT INTO reservations (user_id, book_id, expires_at)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? DAY))",
            [$userId, $bookId, $expiryDays]
        );
        return (int) $db->lastInsertId();
    }

    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT r.*, b.title as book_title, b.author as book_author, b.cover_image,
                    u.first_name, u.last_name, u.email
             FROM reservations r
             JOIN books b ON r.book_id = b.id
             JOIN users u ON r.user_id = u.id
             WHERE r.id = ?",
            [$id]
        );
        return $stmt->fetch() ?: null;
    }

    public static function getByUser(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT r.*, b.title as book_title, b.author as book_author, b.cover_image
             FROM reservations r JOIN books b ON r.book_id = b.id
             WHERE r.user_id = ? AND r.status IN ('pending', 'confirmed')
             ORDER BY r.reserved_at DESC",
            [$userId]
        );
        return $stmt->fetchAll();
    }

    public static function getAllPending(int $page = 1, int $perPage = 20): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->query("SELECT COUNT(*) as total FROM reservations WHERE status = 'pending'");
        $total = $countStmt->fetch()->total;

        $stmt = $db->query(
            "SELECT r.*, b.title as book_title, b.author as book_author,
                    u.first_name, u.last_name, u.email
             FROM reservations r
             JOIN books b ON r.book_id = b.id
             JOIN users u ON r.user_id = u.id
             WHERE r.status IN ('pending', 'confirmed')
             ORDER BY r.reserved_at ASC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        return ['reservations' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function confirm(int $id, int $confirmedBy): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE reservations SET status = 'confirmed', confirmed_by = ? WHERE id = ?",
            [$confirmedBy, $id]
        );
    }

    public static function cancel(int $id): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE reservations SET status = 'cancelled' WHERE id = ?", [$id]);
    }

    public static function complete(int $id): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE reservations SET status = 'completed' WHERE id = ?", [$id]);
    }

    public static function hasActiveReservation(int $userId, int $bookId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM reservations
             WHERE user_id = ? AND book_id = ? AND status IN ('pending', 'confirmed')",
            [$userId, $bookId]
        );
        return (int) $stmt->fetch()->cnt > 0;
    }

    public static function expireOld(): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE reservations SET status = 'expired' WHERE status IN ('pending', 'confirmed') AND expires_at < NOW()");
    }

    public static function countPending(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM reservations WHERE status = 'pending'");
        return (int) $stmt->fetch()->cnt;
    }
}
