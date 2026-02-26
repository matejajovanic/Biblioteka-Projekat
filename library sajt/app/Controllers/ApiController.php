<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Book;
use App\Models\Notification;

class ApiController extends Controller
{
    public function searchBooks(): void
    {
        $query = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
        $categoryId = (int)($_GET['category'] ?? 0) ?: null;

        if (empty($query) && !$categoryId) {
            $this->json(['books' => [], 'total' => 0]);
        }

        $result = Book::search($query, $categoryId, 1, 12);
        $this->json($result);
    }

    public function googleBooks(): void
    {
        $query = urlencode(trim($_GET['q'] ?? ''));
        if (empty($query)) {
            $this->json(['items' => []]);
        }

        $url = "https://www.googleapis.com/books/v1/volumes?q={$query}&maxResults=10&printType=books";
        $apiKey = GOOGLE_BOOKS_API_KEY;
        if ($apiKey) {
            $url .= "&key={$apiKey}";
        }

        $response = @file_get_contents($url);
        if (!$response) {
            $this->json(['items' => [], 'error' => 'API greška'], 500);
        }

        $data = json_decode($response, true);
        $items = [];

        foreach (($data['items'] ?? []) as $item) {
            $info = $item['volumeInfo'] ?? [];
            $items[] = [
                'id' => $item['id'],
                'title' => $info['title'] ?? 'Nepoznato',
                'authors' => $info['authors'] ?? ['Nepoznat'],
                'publisher' => $info['publisher'] ?? '',
                'publishedDate' => $info['publishedDate'] ?? '',
                'description' => mb_substr($info['description'] ?? '', 0, 200),
                'pageCount' => $info['pageCount'] ?? 0,
                'thumbnail' => $info['imageLinks']['thumbnail'] ?? '',
                'isbn' => $this->extractIsbn($info['industryIdentifiers'] ?? []),
            ];
        }

        $this->json(['items' => $items]);
    }

    public function notificationCount(): void
    {
        if (!Auth::check()) {
            $this->json(['count' => 0]);
        }
        $count = Notification::countUnread(Auth::id());
        $this->json(['count' => $count]);
    }

    private function extractIsbn(array $identifiers): string
    {
        foreach ($identifiers as $id) {
            if ($id['type'] === 'ISBN_13') return $id['identifier'];
        }
        foreach ($identifiers as $id) {
            if ($id['type'] === 'ISBN_10') return $id['identifier'];
        }
        return '';
    }
}
