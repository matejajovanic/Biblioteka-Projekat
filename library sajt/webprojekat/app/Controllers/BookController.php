<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Book;
use App\Models\Category;
use App\Models\Review;

class BookController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $result = Book::getAll($page);

        $this->view('books.index', [
            'pageTitle' => 'Katalog knjiga',
            'books' => $result['books'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'categories' => Category::getAll(),
            'languages' => Book::getLanguages(),
            'yearRange' => Book::getYearRange(),
            'filters' => [],
        ]);
    }

    public function search(): void
    {
        $query = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
        $categoryId = (int)($_GET['category'] ?? 0) ?: null;
        $page = max(1, (int)($_GET['page'] ?? 1));

        $filters = [
            'language' => trim($_GET['language'] ?? ''),
            'year_from' => $_GET['year_from'] ?? '',
            'year_to' => $_GET['year_to'] ?? '',
            'available_only' => $_GET['available_only'] ?? '',
            'min_rating' => $_GET['min_rating'] ?? '',
            'sort' => $_GET['sort'] ?? '',
        ];

        $result = Book::search($query, $categoryId, $page, 12, $filters);

        $this->view('books.index', [
            'pageTitle' => 'Pretraga: ' . ($query ?: 'Sve knjige'),
            'books' => $result['books'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'categories' => Category::getAll(),
            'languages' => Book::getLanguages(),
            'yearRange' => Book::getYearRange(),
            'searchQuery' => $query,
            'selectedCategory' => $categoryId,
            'filters' => $filters,
        ]);
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $book = Book::findById($id);

        if (!$book) {
            http_response_code(404);
            $this->view('errors.404', ['pageTitle' => 'Knjiga nije pronađena']);
            return;
        }

        $reviews = Review::getByBook($id);
        $avgRating = Book::getAverageRating($id);
        $hasReviewed = Auth::check() ? Review::hasReviewed(Auth::id(), $id) : false;

        $this->view('books.show', [
            'pageTitle' => $book->title,
            'book' => $book,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'hasReviewed' => $hasReviewed,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function popular(): void
    {
        $books = Book::getPopular(20);
        $this->view('books.popular', [
            'pageTitle' => 'Najpopularnije knjige',
            'books' => $books,
        ]);
    }

    public function newest(): void
    {
        $books = Book::getNewest(20);
        $this->view('books.newest', [
            'pageTitle' => 'Najnovije knjige',
            'books' => $books,
        ]);
    }

    public function scan(): void
    {
        $qr = htmlspecialchars(trim($_GET['code'] ?? ''), ENT_QUOTES, 'UTF-8');
        if ($qr) {
            $db = \App\Core\Database::getInstance();
            $stmt = $db->query("SELECT id FROM books WHERE qr_code = ?", [$qr]);
            $book = $stmt->fetch();
            if ($book) {
                $this->redirect('books/show?id=' . $book->id);
                return;
            }
        }
        $this->view('books.scan', [
            'pageTitle' => 'Skeniraj QR kod knjige',
            'csrf_token' => $this->csrf(),
        ]);
    }
}
