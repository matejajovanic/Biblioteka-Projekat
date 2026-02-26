<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Setting;

class LibrarianController extends Controller
{
    public function __construct()
    {
        // Update overdue loans on each librarian access
        Loan::updateOverdue();
        Reservation::expireOld();
    }

    public function dashboard(): void
    {
        $this->requireRole('librarian');
        $this->view('librarian.dashboard', [
            'pageTitle' => 'Bibliotekar - Kontrolna tabla',
            'totalBooks' => Book::count(),
            'activeLoans' => Loan::countActive(),
            'overdueLoans' => Loan::countOverdue(),
            'pendingReservations' => Reservation::countPending(),
            'totalMembers' => User::countByRole('user'),
        ]);
    }

    public function books(): void
    {
        $this->requireRole('librarian');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
        $result = $search ? Book::search($search, null, $page, 20) : Book::getAll($page, 20);

        $this->view('librarian.books', [
            'pageTitle' => 'Upravljanje knjigama',
            'books' => $result['books'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'searchQuery' => $search,
        ]);
    }

    public function addBookForm(): void
    {
        $this->requireRole('librarian');
        $this->view('librarian.book-form', [
            'pageTitle' => 'Dodaj novu knjigu',
            'categories' => Category::getAll(),
            'locations' => Location::getAll(),
            'book' => null,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function addBook(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/books/add');
        }

        $data = $this->getBookData();
        $errors = $this->validateBookData($data);

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $_SESSION['old_input'] = $data;
            $this->redirect('librarian/books/add');
        }

        Book::create($data);

        Notification::notifyAllMembers(
            'Nova knjiga u biblioteci',
            "Dodata je nova knjiga: \"{$data['title']}\" - {$data['author']}. Pogledajte u katalogu!",
            'new_book'
        );

        Session::setFlash('success', 'Knjiga je uspešno dodata.');
        unset($_SESSION['old_input']);
        $this->redirect('librarian/books');
    }

    public function editBookForm(): void
    {
        $this->requireRole('librarian');
        $id = (int) ($_GET['id'] ?? 0);
        $book = Book::findById($id);
        if (!$book) {
            Session::setFlash('error', 'Knjiga nije pronađena.');
            $this->redirect('librarian/books');
        }

        $this->view('librarian.book-form', [
            'pageTitle' => 'Izmeni knjigu',
            'categories' => Category::getAll(),
            'locations' => Location::getAll(),
            'book' => $book,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function editBook(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/books');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->getBookData();
        $errors = $this->validateBookData($data);

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $this->redirect('librarian/books/edit?id=' . $id);
        }

        Book::update($id, $data);
        Session::setFlash('success', 'Knjiga je uspešno ažurirana.');
        $this->redirect('librarian/books');
    }

    public function deleteBook(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/books');
        }

        $id = (int) ($_POST['id'] ?? 0);
        Book::delete($id);
        Session::setFlash('success', 'Knjiga je obrisana.');
        $this->redirect('librarian/books');
    }

    public function importBookForm(): void
    {
        $this->requireRole('librarian');
        $this->view('librarian.import-book', [
            'pageTitle' => 'Uvezi knjigu iz Google Books',
            'categories' => Category::getAll(),
            'locations' => Location::getAll(),
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function importBook(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/books/import');
        }

        $googleId = htmlspecialchars(trim($_POST['google_books_id'] ?? ''), ENT_QUOTES, 'UTF-8');
        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $locationId = (int) ($_POST['location_id'] ?? 0) ?: null;
        $copies = max(1, (int) ($_POST['total_copies'] ?? 1));

        if (empty($googleId)) {
            Session::setFlash('error', 'Izaberite knjigu iz pretrage.');
            $this->redirect('librarian/books/import');
        }

        // Fetch book data from Google Books API
        $url = "https://www.googleapis.com/books/v1/volumes/{$googleId}";
        $apiKey = GOOGLE_BOOKS_API_KEY;
        if ($apiKey) {
            $url .= "?key={$apiKey}";
        }

        $response = @file_get_contents($url);
        if (!$response) {
            Session::setFlash('error', 'Greška pri dohvatanju podataka sa Google Books.');
            $this->redirect('librarian/books/import');
        }

        $bookData = json_decode($response, true);
        $info = $bookData['volumeInfo'] ?? [];

        $data = [
            'title' => $info['title'] ?? 'Nepoznato',
            'author' => implode(', ', $info['authors'] ?? ['Nepoznat']),
            'isbn' => $this->extractIsbn($info['industryIdentifiers'] ?? []),
            'description' => $info['description'] ?? null,
            'category_id' => $categoryId,
            'publisher' => $info['publisher'] ?? null,
            'publish_year' => isset($info['publishedDate']) ? (int) substr($info['publishedDate'], 0, 4) : null,
            'page_count' => $info['pageCount'] ?? null,
            'language' => $info['language'] ?? 'sr',
            'cover_image' => $info['imageLinks']['thumbnail'] ?? null,
            'total_copies' => $copies,
            'available_copies' => $copies,
            'google_books_id' => $googleId,
            'location_id' => $locationId,
        ];

        Book::create($data);

        Notification::notifyAllMembers(
            'Nova knjiga u biblioteci',
            "Dodata je nova knjiga: \"{$data['title']}\" - {$data['author']}. Pogledajte u katalogu!",
            'new_book'
        );

        Session::setFlash('success', "Knjiga \"{$data['title']}\" je uspešno uvezena.");
        $this->redirect('librarian/books');
    }

    public function loans(): void
    {
        $this->requireRole('librarian');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = Loan::getAllActive($page);

        $this->view('librarian.loans', [
            'pageTitle' => 'Zaduživanja',
            'loans' => $result['loans'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function issueLoan(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/loans');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $user = User::findById($userId);
        $book = Book::findById($bookId);

        if (!$user || !$book) {
            Session::setFlash('error', 'Korisnik ili knjiga nisu pronađeni.');
            $this->redirect('librarian/loans');
        }

        if ($book->available_copies <= 0) {
            Session::setFlash('error', 'Nema dostupnih primeraka.');
            $this->redirect('librarian/loans');
        }

        $maxLoans = (int) Setting::get('max_loans_per_user', 5);
        if (Loan::countActiveByUser($userId) >= $maxLoans) {
            Session::setFlash('error', "Korisnik ima maksimalan broj zaduženja ({$maxLoans}).");
            $this->redirect('librarian/loans');
        }

        $days = (int) Setting::get('loan_period_days', 14);
        Loan::create($userId, $bookId, Auth::id(), $days);
        Notification::create($userId, 'Knjiga zadužena', "Zadužili ste knjigu \"{$book->title}\". Rok za vraćanje: " . date('d.m.Y', strtotime("+{$days} days")) . ".", 'reminder');

        Session::setFlash('success', 'Knjiga je uspešno zadužena.');
        $this->redirect('librarian/loans');
    }

    public function returnBook(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/loans');
        }

        $loanId = (int) ($_POST['loan_id'] ?? 0);
        $loan = Loan::findById($loanId);
        if (!$loan) {
            Session::setFlash('error', 'Zaduživanje nije pronađeno.');
            $this->redirect('librarian/loans');
        }

        Loan::returnBook($loanId);
        Notification::create($loan->user_id, 'Knjiga vraćena', "Knjiga \"{$loan->book_title}\" je uspešno vraćena.", 'general');

        Session::setFlash('success', 'Knjiga je uspešno vraćena.');
        $this->redirect('librarian/loans');
    }

    public function reservations(): void
    {
        $this->requireRole('librarian');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = Reservation::getAllPending($page);

        $this->view('librarian.reservations', [
            'pageTitle' => 'Rezervacije',
            'reservations' => $result['reservations'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function confirmReservation(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/reservations');
        }

        $id = (int) ($_POST['reservation_id'] ?? 0);
        $reservation = Reservation::findById($id);

        if (!$reservation) {
            Session::setFlash('error', 'Rezervacija nije pronađena.');
            $this->redirect('librarian/reservations');
        }

        $db = \App\Core\Database::getInstance();
        $db->beginTransaction();

        try {
            // 1. Mark reservation as confirmed/completed
            Reservation::confirm($id, Auth::id());
            Reservation::complete($id);

            // 2. Create the loan (this automatically decrements available copies)
            $days = (int) Setting::get('loan_period_days', 14);
            Loan::create($reservation->user_id, $reservation->book_id, Auth::id(), $days);

            // 3. Notify user
            Notification::create(
                $reservation->user_id,
                'Rezervacija spremna / Knjiga zadužena',
                "Vaša rezervacija za knjigu \"{$reservation->book_title}\" je odobrena i knjiga vam je zadužena. Rok za vraćanje: " . date('d.m.Y', strtotime("+{$days} days")) . ".",
                'loan'
            );

            $db->commit();
            Session::setFlash('success', 'Rezervacija je odobrena i knjiga je uspešno zadužena korisniku.');
        } catch (\Exception $e) {
            $db->rollBack();
            Session::setFlash('error', 'Greška pri odobravanju rezervacije: ' . $e->getMessage());
        }

        $this->redirect('librarian/reservations');
    }

    public function cancelReservation(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/reservations');
        }

        $id = (int) ($_POST['reservation_id'] ?? 0);
        $reservation = Reservation::findById($id);
        if ($reservation) {
            Reservation::cancel($id);
            Notification::create($reservation->user_id, 'Rezervacija otkazana', "Vaša rezervacija za knjigu \"{$reservation->book_title}\" je otkazana od strane bibliotekara.", 'reservation');
        }

        Session::setFlash('success', 'Rezervacija je otkazana.');
        $this->redirect('librarian/reservations');
    }

    public function members(): void
    {
        $this->requireRole('librarian');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = htmlspecialchars(trim($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
        $result = User::getAllMembers($page, 20, $search);

        $this->view('librarian.members', [
            'pageTitle' => 'Članovi biblioteke',
            'members' => $result['users'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
            'searchQuery' => $search,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function viewMember(): void
    {
        $this->requireRole('librarian');
        $id = (int) ($_GET['id'] ?? 0);
        $member = User::findById($id);
        if (!$member || $member->role !== 'user') {
            Session::setFlash('error', 'Član nije pronađen.');
            $this->redirect('librarian/members');
        }

        $loans = Loan::getActiveByUser($id);
        $history = Loan::getHistoryByUser($id);

        $this->view('librarian.member-view', [
            'pageTitle' => $member->first_name . ' ' . $member->last_name,
            'member' => $member,
            'activeLoans' => $loans,
            'history' => $history['loans'],
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function blockMember(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/members');
        }

        $id = (int) ($_POST['user_id'] ?? 0);
        $reason = htmlspecialchars(trim($_POST['reason'] ?? 'Neodgovorno ponašanje'), ENT_QUOTES, 'UTF-8');
        User::block($id, $reason);
        Notification::create($id, 'Nalog blokiran', "Vaš nalog je blokiran. Razlog: {$reason}", 'penalty');

        Session::setFlash('success', 'Korisnik je blokiran.');
        $this->redirect('librarian/members');
    }

    public function unblockMember(): void
    {
        $this->requireRole('librarian');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('librarian/members');
        }

        $id = (int) ($_POST['user_id'] ?? 0);
        User::unblock($id);
        Session::setFlash('success', 'Korisnik je odblokiran.');
        $this->redirect('librarian/members');
    }

    // Helpers
    private function getBookData(): array
    {
        return [
            'title' => htmlspecialchars(trim($_POST['title'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'author' => htmlspecialchars(trim($_POST['author'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'isbn' => htmlspecialchars(trim($_POST['isbn'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars(trim($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'category_id' => (int) ($_POST['category_id'] ?? 0) ?: null,
            'publisher' => htmlspecialchars(trim($_POST['publisher'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'publish_year' => (int) ($_POST['publish_year'] ?? 0) ?: null,
            'page_count' => (int) ($_POST['page_count'] ?? 0) ?: null,
            'language' => htmlspecialchars(trim($_POST['language'] ?? 'Srpski'), ENT_QUOTES, 'UTF-8'),
            'cover_image' => filter_input(INPUT_POST, 'cover_image', FILTER_SANITIZE_URL),
            'total_copies' => max(1, (int) ($_POST['total_copies'] ?? 1)),
            'available_copies' => max(0, (int) ($_POST['available_copies'] ?? 1)),
            'location_id' => (int) ($_POST['location_id'] ?? 0) ?: null,
        ];
    }

    private function validateBookData(array $data): array
    {
        $errors = [];
        if (empty($data['title']))
            $errors[] = 'Naslov je obavezan.';
        if (empty($data['author']))
            $errors[] = 'Autor je obavezan.';
        if ($data['total_copies'] < 1)
            $errors[] = 'Broj primeraka mora biti najmanje 1.';
        return $errors;
    }

    private function extractIsbn(array $identifiers): ?string
    {
        foreach ($identifiers as $id) {
            if ($id['type'] === 'ISBN_13')
                return $id['identifier'];
        }
        foreach ($identifiers as $id) {
            if ($id['type'] === 'ISBN_10')
                return $id['identifier'];
        }
        return null;
    }
}
