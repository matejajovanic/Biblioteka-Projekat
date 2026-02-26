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
             ORDER BY FIELD(rp.status, 'reading', 'paused', 'want_to_read', 'completed'), rp.updated_at DESC",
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
            $sql = "UPDATE reading_progress SET current_page = ?, status = ?, notes = ?, last_read_at = NOW()";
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
                "INSERT INTO reading_progress (user_id, book_id, current_page, total_pages, status, notes, last_read_at)
                 VALUES (?, ?, ?, ?, ?, ?, NOW())",
                [$userId, $bookId, $data['current_page'], $data['total_pages'] ?? 0, $data['status'], $data['notes'] ?? null]
            );
        }
    }

    public static function delete(int $userId, int $bookId): void
    {
        $db = Database::getInstance();
        $db->query("DELETE FROM reading_progress WHERE user_id = ? AND book_id = ?", [$userId, $bookId]);
    }

    /**
     * Izračunaj day streak - koliko dana zaredom je korisnik ažurirao napredak
     */
    public static function getDayStreak(int $userId): int
    {
        $db = Database::getInstance();
        // Uzmi sve datume kad je korisnik ažurirao napredak (unique dani)
        $stmt = $db->query(
            "SELECT DISTINCT DATE(last_read_at) as read_date
             FROM reading_progress
             WHERE user_id = ? AND last_read_at IS NOT NULL
             ORDER BY read_date DESC",
            [$userId]
        );
        $dates = $stmt->fetchAll();

        if (empty($dates)) return 0;

        $streak = 0;
        $today = new \DateTime('today');

        foreach ($dates as $i => $row) {
            $date = new \DateTime($row->read_date);
            $expectedDate = (clone $today)->modify("-{$streak} days");

            if ($date->format('Y-m-d') === $expectedDate->format('Y-m-d')) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Statistika čitanja za korisnika
     */
    public static function getStats(int $userId): object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT
                COUNT(*) as total_books,
                SUM(CASE WHEN status = 'reading' THEN 1 ELSE 0 END) as reading,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'want_to_read' THEN 1 ELSE 0 END) as want_to_read,
                SUM(CASE WHEN status = 'paused' THEN 1 ELSE 0 END) as paused,
                COALESCE(SUM(current_page), 0) as total_pages_read,
                COALESCE(SUM(CASE WHEN status = 'completed' THEN total_pages ELSE 0 END), 0) as completed_pages
             FROM reading_progress
             WHERE user_id = ?",
            [$userId]
        );
        return $stmt->fetch();
    }

    /**
     * Mesecna statistika citanja za grafikon (poslednjih 12 meseci)
     */
    public static function getMonthlyStats(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT DATE_FORMAT(last_read_at, '%Y-%m') as month,
                    COUNT(DISTINCT book_id) as books_read,
                    SUM(current_page) as pages_read
             FROM reading_progress
             WHERE user_id = ? AND last_read_at IS NOT NULL
               AND last_read_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY DATE_FORMAT(last_read_at, '%Y-%m')
             ORDER BY month ASC",
            [$userId]
        );
        return $stmt->fetchAll();
    }

    /**
     * Statistika po kategorijama (za pie chart)
     */
    public static function getCategoryStats(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT c.name as category_name, COUNT(*) as count
             FROM reading_progress rp
             JOIN books b ON rp.book_id = b.id
             LEFT JOIN categories c ON b.category_id = c.id
             WHERE rp.user_id = ?
             GROUP BY c.id, c.name
             ORDER BY count DESC",
            [$userId]
        );
        return $stmt->fetchAll();
    }

    /**
     * Nedeljni aktivnost (poslednjih 52 nedelje)
     */
    public static function getWeeklyActivity(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT YEARWEEK(last_read_at, 1) as week_num,
                    MIN(DATE(last_read_at)) as week_start,
                    COUNT(DISTINCT DATE(last_read_at)) as active_days,
                    COUNT(DISTINCT book_id) as books_touched
             FROM reading_progress
             WHERE user_id = ? AND last_read_at IS NOT NULL
               AND last_read_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY YEARWEEK(last_read_at, 1)
             ORDER BY week_num ASC",
            [$userId]
        );
        return $stmt->fetchAll();
    }
}
