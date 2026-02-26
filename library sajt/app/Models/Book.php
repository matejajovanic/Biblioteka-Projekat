<?php

namespace App\Models;

use App\Core\Database;

class Book
{
    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             WHERE b.id = ?", [$id]
        );
        return $stmt->fetch() ?: null;
    }

    public static function getAll(int $page = 1, int $perPage = 12): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->query("SELECT COUNT(*) as total FROM books");
        $total = $countStmt->fetch()->total;

        $stmt = $db->query(
            "SELECT b.*, c.name as category_name FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             ORDER BY b.created_at DESC LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        return ['books' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function search(string $query, ?int $categoryId = null, int $page = 1, int $perPage = 12): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = "WHERE 1=1";

        if ($query) {
            $where .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ? OR MATCH(b.title, b.author, b.description) AGAINST(? IN BOOLEAN MODE))";
            $like = "%{$query}%";
            $params = [$like, $like, $like, $query];
        }

        if ($categoryId) {
            $where .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }

        $countStmt = $db->query("SELECT COUNT(*) as total FROM books b {$where}", $params);
        $total = $countStmt->fetch()->total;

        $params[] = $perPage;
        $params[] = $offset;
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             {$where} ORDER BY b.title ASC LIMIT ? OFFSET ?",
            $params
        );

        return ['books' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function getPopular(int $limit = 8): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name, COUNT(l.id) as loan_count
             FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             LEFT JOIN loans l ON b.id = l.book_id
             GROUP BY b.id
             ORDER BY loan_count DESC
             LIMIT ?",
            [$limit]
        );
        return $stmt->fetchAll();
    }

    public static function getNewest(int $limit = 8): array
    {
        $db = Database::getInstance();
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             ORDER BY b.created_at DESC LIMIT ?",
            [$limit]
        );
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO books (title, author, isbn, description, category_id, publisher, publish_year, page_count, language, cover_image, total_copies, available_copies, google_books_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['title'], $data['author'], $data['isbn'] ?? null,
                $data['description'] ?? null, $data['category_id'] ?? null,
                $data['publisher'] ?? null, $data['publish_year'] ?? null,
                $data['page_count'] ?? null, $data['language'] ?? 'Srpski',
                $data['cover_image'] ?? null,
                $data['total_copies'] ?? 1, $data['available_copies'] ?? $data['total_copies'] ?? 1,
                $data['google_books_id'] ?? null
            ]
        );
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE books SET title=?, author=?, isbn=?, description=?, category_id=?,
             publisher=?, publish_year=?, page_count=?, language=?, cover_image=?,
             total_copies=?, available_copies=? WHERE id=?",
            [
                $data['title'], $data['author'], $data['isbn'] ?? null,
                $data['description'] ?? null, $data['category_id'] ?? null,
                $data['publisher'] ?? null, $data['publish_year'] ?? null,
                $data['page_count'] ?? null, $data['language'] ?? 'Srpski',
                $data['cover_image'] ?? null,
                $data['total_copies'] ?? 1, $data['available_copies'] ?? 1, $id
            ]
        );
    }

    public static function delete(int $id): void
    {
        $db = Database::getInstance();
        $db->query("DELETE FROM books WHERE id = ?", [$id]);
    }

    public static function updateAvailableCopies(int $id, int $change): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE books SET available_copies = available_copies + ? WHERE id = ? AND available_copies + ? >= 0", [$change, $id, $change]);
    }

    public static function count(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM books");
        return (int)$stmt->fetch()->cnt;
    }

    public static function getAverageRating(int $bookId): float
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE book_id = ?", [$bookId]);
        return round((float)($stmt->fetch()->avg_rating ?? 0), 1);
    }
}
