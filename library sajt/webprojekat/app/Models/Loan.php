<?php

namespace App\Models;

use App\Core\Database;

class Loan
{
    public static function create(int $userId, int $bookId, int $issuedBy, int $days = 14): int
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO loans (user_id, book_id, issued_by, due_date)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? DAY))",
            [$userId, $bookId, $issuedBy, $days]
        );
        Book::updateAvailableCopies($bookId, -1);
        return (int) $db->lastInsertId();
    }

    public static function returnBook(int $loanId): void
    {
        $db = Database::getInstance();
        $loan = self::findById($loanId);
        if ($loan) {
            $status = 'returned';
            $penalty = 0;
            if (strtotime($loan->due_date) < time()) {
                $daysLate = ceil((time() - strtotime($loan->due_date)) / 86400);
                $penaltyPerDay = Setting::get('penalty_per_day', 50);
                $penalty = $daysLate * $penaltyPerDay;
            }
            $db->query(
                "UPDATE loans SET return_date = NOW(), status = ?, penalty_amount = ? WHERE id = ?",
                [$status, $penalty, $loanId]
            );
            Book::updateAvailableCopies($loan->book_id, 1);
        }
    }

    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, b.author as book_author, b.cover_image,
                    u.first_name, u.last_name, u.email
             FROM loans l
             JOIN books b ON l.book_id = b.id
             JOIN users u ON l.user_id = u.id
             WHERE l.id = ?",
            [$id]
        );
        return $stmt->fetch() ?: null;
    }

    public static function getActiveByUser(int $userId): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, b.author as book_author, b.cover_image
             FROM loans l
             JOIN books b ON l.book_id = b.id
             WHERE l.user_id = ? AND l.status IN ('active', 'overdue')
             ORDER BY l.due_date ASC",
            [$userId]
        );
        return $stmt->fetchAll();
    }

    public static function getHistoryByUser(int $userId, int $page = 1, int $perPage = 10): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->query("SELECT COUNT(*) as total FROM loans WHERE user_id = ?", [$userId]);
        $total = $countStmt->fetch()->total;

        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, b.author as book_author, b.cover_image
             FROM loans l JOIN books b ON l.book_id = b.id
             WHERE l.user_id = ? ORDER BY l.loan_date DESC LIMIT ? OFFSET ?",
            [$userId, $perPage, $offset]
        );

        return ['loans' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function getAllActive(int $page = 1, int $perPage = 20): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->query("SELECT COUNT(*) as total FROM loans WHERE status IN ('active', 'overdue')");
        $total = $countStmt->fetch()->total;

        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, b.author as book_author,
                    u.first_name, u.last_name, u.email
             FROM loans l
             JOIN books b ON l.book_id = b.id
             JOIN users u ON l.user_id = u.id
             WHERE l.status IN ('active', 'overdue')
             ORDER BY l.due_date ASC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        return ['loans' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function countActiveByUser(int $userId): int
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT COUNT(*) as cnt FROM loans WHERE user_id = ? AND status IN ('active', 'overdue')",
            [$userId]
        );
        return (int) $stmt->fetch()->cnt;
    }

    public static function countActive(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM loans WHERE status IN ('active', 'overdue')");
        return (int) $stmt->fetch()->cnt;
    }

    public static function countOverdue(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM loans WHERE status = 'active' AND due_date < NOW()");
        return (int) $stmt->fetch()->cnt;
    }

    public static function countTotal(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM loans");
        return (int) $stmt->fetch()->cnt;
    }

    public static function updateOverdue(): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE loans SET status = 'overdue' WHERE status = 'active' AND due_date < NOW()");
    }

    public static function getDueSoon(int $days = 2): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT l.*, b.title as book_title, u.email, u.first_name
             FROM loans l
             JOIN books b ON l.book_id = b.id
             JOIN users u ON l.user_id = u.id
             WHERE l.status = 'active' AND l.due_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL ? DAY)",
            [$days]
        );
        return $stmt->fetchAll();
    }
}
