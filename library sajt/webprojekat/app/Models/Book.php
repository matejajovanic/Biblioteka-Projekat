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
             WHERE b.id = ?",
            [$id]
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

    public static function search(string $query, ?int $categoryId = null, int $page = 1, int $perPage = 12, array $filters = []): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = "WHERE 1=1";
        $hasRatingJoin = false;

        if ($query) {
            $where .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ? OR MATCH(b.title, b.author, b.description) AGAINST(? IN BOOLEAN MODE))";
            $like = "%{$query}%";
            $params = [$like, $like, $like, $query];
        }

        if ($categoryId) {
            $where .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }

        if (!empty($filters['language'])) {
            $where .= " AND b.language = ?";
            $params[] = $filters['language'];
        }

        if (!empty($filters['year_from'])) {
            $where .= " AND b.publish_year >= ?";
            $params[] = (int) $filters['year_from'];
        }

        if (!empty($filters['year_to'])) {
            $where .= " AND b.publish_year <= ?";
            $params[] = (int) $filters['year_to'];
        }

        if (!empty($filters['available_only'])) {
            $where .= " AND b.available_copies > 0";
        }

        $ratingJoin = "";
        if (!empty($filters['min_rating']) || (!empty($filters['sort']) && $filters['sort'] === 'rating')) {
            $ratingJoin = " LEFT JOIN (SELECT book_id, AVG(rating) as avg_rating FROM reviews GROUP BY book_id) r ON b.id = r.book_id";
            $hasRatingJoin = true;
        }

        if (!empty($filters['min_rating'])) {
            $where .= " AND r.avg_rating >= ?";
            $params[] = (float) $filters['min_rating'];
        }

        $orderBy = "ORDER BY b.title ASC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'newest':
                    $orderBy = "ORDER BY b.publish_year DESC, b.created_at DESC";
                    break;
                case 'oldest':
                    $orderBy = "ORDER BY b.publish_year ASC";
                    break;
                case 'title_az':
                    $orderBy = "ORDER BY b.title ASC";
                    break;
                case 'title_za':
                    $orderBy = "ORDER BY b.title DESC";
                    break;
                case 'rating':
                    $orderBy = "ORDER BY avg_rating DESC";
                    break;
            }
        }

        $countStmt = $db->query("SELECT COUNT(*) as total FROM books b {$ratingJoin} {$where}", $params);
        $total = $countStmt->fetch()->total;

        $params[] = $perPage;
        $params[] = $offset;
        $selectExtra = $hasRatingJoin ? ", r.avg_rating" : "";
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name{$selectExtra} FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             {$ratingJoin} {$where} {$orderBy} LIMIT ? OFFSET ?",
            $params
        );

        return ['books' => $stmt->fetchAll(), 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function getLanguages(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT DISTINCT language FROM books WHERE language IS NOT NULL AND language != '' ORDER BY language");
        return array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'language');
    }

    public static function getYearRange(): object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT MIN(publish_year) as min_year, MAX(publish_year) as max_year FROM books WHERE publish_year IS NOT NULL");
        return $stmt->fetch();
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

        // QR Code generation logic if not provided
        // Since we want BOOK-XXXXX format based on ID, we'll do an update after insert
        // OR better, we can pre-generate a unique value or use a temporary one.
        // Let's use a transaction to be safe.

        $db->beginTransaction();
        try {
            $db->query(
                "INSERT INTO books (title, author, isbn, description, category_id, publisher, publish_year, page_count, language, cover_image, total_copies, available_copies, google_books_id, location_id, qr_code)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $data['title'],
                    $data['author'],
                    $data['isbn'] ?? null,
                    $data['description'] ?? null,
                    $data['category_id'] ?? null,
                    $data['publisher'] ?? null,
                    $data['publish_year'] ?? null,
                    $data['page_count'] ?? null,
                    $data['language'] ?? 'Srpski',
                    $data['cover_image'] ?? null,
                    $data['total_copies'] ?? 1,
                    $data['available_copies'] ?? $data['total_copies'] ?? 1,
                    $data['google_books_id'] ?? null,
                    $data['location_id'] ?? null,
                    $data['qr_code'] ?? 'TEMP'
                ]
            );
            $id = (int) $db->lastInsertId();

            // If qr_code was not provided, generate it based on ID
            if (empty($data['qr_code'])) {
                $qrCode = 'BOOK-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
                $db->query("UPDATE books SET qr_code = ? WHERE id = ?", [$qrCode, $id]);
            }

            $db->commit();
            return $id;
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE books SET title=?, author=?, isbn=?, description=?, category_id=?,
             publisher=?, publish_year=?, page_count=?, language=?, cover_image=?,
             total_copies=?, available_copies=?, location_id=? WHERE id=?",
            [
                $data['title'],
                $data['author'],
                $data['isbn'] ?? null,
                $data['description'] ?? null,
                $data['category_id'] ?? null,
                $data['publisher'] ?? null,
                $data['publish_year'] ?? null,
                $data['page_count'] ?? null,
                $data['language'] ?? 'Srpski',
                $data['cover_image'] ?? null,
                $data['total_copies'] ?? 1,
                $data['available_copies'] ?? 1,
                $data['location_id'] ?? null,
                $id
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
        return (int) $stmt->fetch()->cnt;
    }

    public static function getAverageRating(int $bookId): float
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE book_id = ?", [$bookId]);
        return round((float) ($stmt->fetch()->avg_rating ?? 0), 1);
    }
}
