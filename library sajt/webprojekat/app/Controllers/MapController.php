<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Location;
use App\Models\Book;

class MapController extends Controller
{
    public function index(): void
    {
        $locations = Location::getAll();
        $floors = Location::getFloors();

        $this->view('home.map', [
            'pageTitle' => 'Mapa biblioteke',
            'locations' => $locations,
            'floors' => $floors,
            'highlightLocation' => null,
        ]);
    }

    public function findBook(): void
    {
        $bookId = (int)($_GET['id'] ?? 0);
        $book = Book::findById($bookId);
        $location = $book ? Location::getForBook($bookId) : null;
        $locations = Location::getAll();
        $floors = Location::getFloors();

        $this->view('home.map', [
            'pageTitle' => 'Mapa - ' . ($book->title ?? 'Knjiga'),
            'locations' => $locations,
            'floors' => $floors,
            'highlightLocation' => $location,
            'searchedBook' => $book,
        ]);
    }
}
