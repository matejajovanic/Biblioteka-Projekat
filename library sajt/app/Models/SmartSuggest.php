<?php

namespace App\Models;

use App\Core\Database;

class SmartSuggest
{
    /**
     * Item-based Collaborative Filtering
     * Finds books that are frequently borrowed by users who also borrowed the same books as the target user
     */
    public static function getRecommendations(int $userId, int $limit = 8): array
    {
        $db = Database::getInstance();

        // Get books the user has already borrowed
        $userBooks = $db->query(
            "SELECT DISTINCT book_id FROM loans WHERE user_id = ?",
            [$userId]
        )->fetchAll();

        if (empty($userBooks)) {
            // No history - return popular books
            return Book::getPopular($limit);
        }

        $userBookIds = array_map(fn($b) => $b->book_id, $userBooks);
        $placeholders = implode(',', array_fill(0, count($userBookIds), '?'));

        // Find users who borrowed the same books
        $similarUsers = $db->query(
            "SELECT DISTINCT user_id FROM loans
             WHERE book_id IN ({$placeholders}) AND user_id != ?",
            [...$userBookIds, $userId]
        )->fetchAll();

        if (empty($similarUsers)) {
            return self::getCategoryBased($userId, $limit);
        }

        $similarUserIds = array_map(fn($u) => $u->user_id, $similarUsers);
        $userPlaceholders = implode(',', array_fill(0, count($similarUserIds), '?'));
        $bookPlaceholders = implode(',', array_fill(0, count($userBookIds), '?'));

        // Find books that similar users borrowed but target user hasn't
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name, COUNT(l.id) as relevance_score
             FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             JOIN loans l ON b.id = l.book_id
             WHERE l.user_id IN ({$userPlaceholders})
               AND b.id NOT IN ({$bookPlaceholders})
             GROUP BY b.id
             ORDER BY relevance_score DESC
             LIMIT ?",
            [...$similarUserIds, ...$userBookIds, $limit]
        );

        $results = $stmt->fetchAll();

        // If not enough results, pad with category-based suggestions
        if (count($results) < $limit) {
            $more = self::getCategoryBased($userId, $limit - count($results));
            $existingIds = array_map(fn($b) => $b->id, $results);
            foreach ($more as $book) {
                if (!in_array($book->id, $existingIds)) {
                    $results[] = $book;
                }
            }
        }

        return $results;
    }

    /**
     * Fallback: recommend books from the same categories the user reads
     */
    private static function getCategoryBased(int $userId, int $limit = 8): array
    {
        $db = Database::getInstance();

        $stmt = $db->query(
            "SELECT b.*, c.name as category_name
             FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             WHERE b.category_id IN (
                 SELECT DISTINCT bo.category_id FROM loans l
                 JOIN books bo ON l.book_id = bo.id
                 WHERE l.user_id = ? AND bo.category_id IS NOT NULL
             )
             AND b.id NOT IN (SELECT book_id FROM loans WHERE user_id = ?)
             AND b.available_copies > 0
             ORDER BY RAND()
             LIMIT ?",
            [$userId, $userId, $limit]
        );

        return $stmt->fetchAll();
    }

    /**
     * Get "Because you read X" type suggestions
     */
    public static function getBecauseYouRead(int $userId, int $limit = 4): array
    {
        $db = Database::getInstance();

        // Get last borrowed book
        $lastBook = $db->query(
            "SELECT b.* FROM loans l JOIN books b ON l.book_id = b.id
             WHERE l.user_id = ? ORDER BY l.loan_date DESC LIMIT 1",
            [$userId]
        )->fetch();

        if (!$lastBook) return [];

        // Find similar books (same author or category)
        $stmt = $db->query(
            "SELECT b.*, c.name as category_name FROM books b
             LEFT JOIN categories c ON b.category_id = c.id
             WHERE b.id != ? AND (b.author = ? OR b.category_id = ?)
             AND b.id NOT IN (SELECT book_id FROM loans WHERE user_id = ?)
             ORDER BY (b.author = ?) DESC, RAND()
             LIMIT ?",
            [$lastBook->id, $lastBook->author, $lastBook->category_id, $userId, $lastBook->author, $limit]
        );

        return ['book' => $lastBook, 'suggestions' => $stmt->fetchAll()];
    }
}
