<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Review;

class ReviewController extends Controller
{
    public function add(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('books');
        }

        $bookId = (int)($_POST['book_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = htmlspecialchars(trim($_POST['comment'] ?? ''), ENT_QUOTES, 'UTF-8');

        if ($rating < 1 || $rating > 5) {
            Session::setFlash('error', 'Ocena mora biti između 1 i 5.');
            $this->redirect('books/show?id=' . $bookId);
        }

        Review::create(Auth::id(), $bookId, $rating, $comment ?: null);
        Session::setFlash('success', 'Recenzija je uspešno dodata.');
        $this->redirect('books/show?id=' . $bookId);
    }

    public function delete(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('books');
        }

        $id = (int)($_POST['review_id'] ?? 0);
        $bookId = (int)($_POST['book_id'] ?? 0);
        Review::delete($id, Auth::id());
        Session::setFlash('success', 'Recenzija je obrisana.');
        $this->redirect('books/show?id=' . $bookId);
    }
}
