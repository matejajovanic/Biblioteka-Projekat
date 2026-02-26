<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\User;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\Notification;
use App\Models\Book;
use App\Models\Setting;
use App\Models\SmartSuggest;
use App\Models\ReadingProgress;
use App\Core\Mailer;

class UserController extends Controller
{
    public function profile(): void
    {
        $this->requireLogin();
        $user = Auth::user();
        $this->view('user.profile', [
            'pageTitle' => 'Moj profil',
            'user' => $user,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('profile');
        }

        $data = [
            'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'phone' => htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'address' => htmlspecialchars(trim($_POST['address'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ];

        $errors = [];
        if (strlen($data['first_name']) < 2)
            $errors[] = 'Ime mora imati najmanje 2 karaktera.';
        if (strlen($data['last_name']) < 2)
            $errors[] = 'Prezime mora imati najmanje 2 karaktera.';

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $this->redirect('profile');
        }

        User::updateProfile(Auth::id(), $data);

        Session::setFlash('success', 'Profil je uspešno ažuriran.');
        $this->redirect('profile');
    }

    public function sendPasswordCode(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Nevažeći zahtev.']);
            return;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

        $user = Auth::user();

        if (!password_verify($currentPassword, $user->password)) {
            $this->json(['success' => false, 'message' => 'Trenutna lozinka nije ispravna.']);
            return;
        }
        if (strlen($newPassword) < 8) {
            $this->json(['success' => false, 'message' => 'Nova lozinka mora imati najmanje 8 karaktera.']);
            return;
        }
        if ($newPassword !== $newPasswordConfirm) {
            $this->json(['success' => false, 'message' => 'Nove lozinke se ne podudaraju.']);
            return;
        }

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $_SESSION['password_change'] = [
            'code' => $code,
            'new_password' => $newPassword,
            'expires' => time() + 600, // 10 minuta
        ];

        $sent = Mailer::sendPasswordChangeCode($user->email, $user->first_name, $code);

        if ($sent) {
            $this->json(['success' => true, 'message' => 'Verifikacioni kod je poslat na vaš email.']);
        } else {
            $this->json(['success' => false, 'message' => 'Greška pri slanju emaila. Proverite SMTP podešavanja.']);
        }
    }

    public function verifyPasswordCode(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Nevažeći zahtev.']);
            return;
        }

        $code = trim($_POST['code'] ?? '');
        $session = $_SESSION['password_change'] ?? null;

        if (!$session) {
            $this->json(['success' => false, 'message' => 'Nema aktivnog zahteva. Pokušajte ponovo.']);
            return;
        }

        if (time() > $session['expires']) {
            unset($_SESSION['password_change']);
            $this->json(['success' => false, 'message' => 'Kod je istekao. Pokušajte ponovo.']);
            return;
        }

        if ($code !== $session['code']) {
            $this->json(['success' => false, 'message' => 'Neispravan verifikacioni kod.']);
            return;
        }

        User::updatePassword(Auth::id(), $session['new_password']);
        unset($_SESSION['password_change']);

        $this->json(['success' => true, 'message' => 'Lozinka je uspešno promenjena!']);
    }

    public function myBooks(): void
    {
        $this->requireLogin();
        $loans = Loan::getActiveByUser(Auth::id());
        $this->view('user.my-books', [
            'pageTitle' => 'Moje zadužene knjige',
            'loans' => $loans,
            'csrf_token' => $this->csrf(),
            'penaltyPerDay' => Setting::get('penalty_per_day', 50)
        ]);
    }

    public function returnBook(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('my-books');
        }

        $loanId = (int) ($_POST['loan_id'] ?? 0);
        $loan = Loan::findById($loanId);

        if (!$loan || $loan->user_id !== Auth::id() || $loan->status === 'returned') {
            Session::setFlash('error', 'Zaduživanje nije pronađeno.');
            $this->redirect('my-books');
        }

        Loan::returnBook($loanId);

        $updatedLoan = Loan::findById($loanId);
        $msg = "Knjiga \"{$loan->book_title}\" je uspešno vraćena.";
        if ($updatedLoan->penalty_amount > 0) {
            $msg .= " Obračunata kazna za kašnjenje: " . number_format($updatedLoan->penalty_amount, 0) . " RSD.";
        }

        Session::setFlash('success', $msg);
        $this->redirect('my-books');
    }

    public function myReservations(): void
    {
        $this->requireLogin();
        $reservations = Reservation::getByUser(Auth::id());
        $this->view('user.my-reservations', [
            'pageTitle' => 'Moje rezervacije',
            'reservations' => $reservations,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function reserve(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('books');
        }

        $bookId = (int) ($_POST['book_id'] ?? 0);
        $book = Book::findById($bookId);

        if (!$book) {
            Session::setFlash('error', 'Knjiga nije pronađena.');
            $this->redirect('books');
        }

        if ($book->available_copies <= 0) {
            Session::setFlash('error', 'Knjiga trenutno nije dostupna.');
            $this->redirect('books/show?id=' . $bookId);
        }

        if (Reservation::hasActiveReservation(Auth::id(), $bookId)) {
            Session::setFlash('error', 'Već imate aktivnu rezervaciju za ovu knjigu.');
            $this->redirect('books/show?id=' . $bookId);
        }

        $maxLoans = (int) Setting::get('max_loans_per_user', 5);
        $activeLoans = Loan::countActiveByUser(Auth::id());
        if ($activeLoans >= $maxLoans) {
            Session::setFlash('error', "Dostigli ste maksimalan broj zaduženja ({$maxLoans}).");
            $this->redirect('books/show?id=' . $bookId);
        }

        Reservation::create(Auth::id(), $bookId);
        Notification::create(Auth::id(), 'Rezervacija kreirana', "Uspešno ste rezervisali knjigu \"{$book->title}\".", 'reservation');

        Session::setFlash('success', 'Knjiga je uspešno rezervisana! Dobićete obaveštenje kada bude spremna za preuzimanje.');
        $this->redirect('my-reservations');
    }

    public function cancelReservation(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('my-reservations');
        }

        $id = (int) ($_POST['reservation_id'] ?? 0);
        $reservation = Reservation::findById($id);

        if (!$reservation || $reservation->user_id !== Auth::id()) {
            Session::setFlash('error', 'Rezervacija nije pronađena.');
            $this->redirect('my-reservations');
        }

        Reservation::cancel($id);
        Session::setFlash('success', 'Rezervacija je otkazana.');
        $this->redirect('my-reservations');
    }

    public function history(): void
    {
        $this->requireLogin();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = Loan::getHistoryByUser(Auth::id(), $page);

        $this->view('user.history', [
            'pageTitle' => 'Istorija zaduživanja',
            'loans' => $result['loans'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'currentPage' => $page,
        ]);
    }

    public function notifications(): void
    {
        $this->requireLogin();
        $notifications = Notification::getByUser(Auth::id());
        $this->view('user.notifications', [
            'pageTitle' => 'Obaveštenja',
            'notifications' => $notifications,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function markNotificationRead(): void
    {
        $this->requireLogin();
        $id = (int) ($_POST['notification_id'] ?? 0);
        Notification::markAsRead($id, Auth::id());
        $this->json(['success' => true]);
    }

    // ---- Smart Suggest (Preporuke) ----
    public function recommendations(): void
    {
        $this->requireLogin();
        $recommendations = SmartSuggest::getRecommendations(Auth::id(), 8);
        $becauseYouRead = SmartSuggest::getBecauseYouRead(Auth::id(), 4);

        $this->view('user.recommendations', [
            'pageTitle' => 'Preporuke za vas',
            'recommendations' => $recommendations,
            'becauseYouRead' => $becauseYouRead,
        ]);
    }

    // ---- Reading Progress ----
    public function readingProgress(): void
    {
        $this->requireLogin();
        $userId = Auth::id();
        $progress = ReadingProgress::getByUser($userId);
        $streak = ReadingProgress::getDayStreak($userId);
        $stats = ReadingProgress::getStats($userId);

        $monthlyStats = ReadingProgress::getMonthlyStats($userId);
        $categoryStats = ReadingProgress::getCategoryStats($userId);

        $this->view('user.reading-progress', [
            'pageTitle' => 'Pracenje citanja',
            'progress' => $progress,
            'streak' => $streak,
            'stats' => $stats,
            'monthlyStats' => $monthlyStats,
            'categoryStats' => $categoryStats,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function updateReadingProgress(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('reading-progress');
        }

        $bookId = (int) ($_POST['book_id'] ?? 0);
        $book = Book::findById($bookId);
        if (!$book) {
            Session::setFlash('error', 'Knjiga nije pronađena.');
            $this->redirect('reading-progress');
        }

        $data = [
            'current_page' => max(0, (int) ($_POST['current_page'] ?? 0)),
            'total_pages' => $book->page_count ?? (int) ($_POST['total_pages'] ?? 0),
            'status' => $_POST['status'] ?? 'reading',
            'notes' => htmlspecialchars(trim($_POST['notes'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ];

        if (!in_array($data['status'], ['reading', 'completed', 'paused', 'want_to_read'])) {
            $data['status'] = 'reading';
        }

        ReadingProgress::upsert(Auth::id(), $bookId, $data);
        Session::setFlash('success', 'Napredak je ažuriran.');
        $this->redirect('reading-progress');
    }

    public function deleteReadingProgress(): void
    {
        $this->requireLogin();
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('reading-progress');
        }

        $bookId = (int) ($_POST['book_id'] ?? 0);
        ReadingProgress::delete(Auth::id(), $bookId);
        Session::setFlash('success', 'Uklonjeno sa liste praćenja.');
        $this->redirect('reading-progress');
    }

    // ---- Virtual Membership Card ----
    public function memberCard(): void
    {
        $this->requireLogin();
        $user = Auth::user();
        $activeLoans = Loan::countActiveByUser(Auth::id());

        $this->view('user.member-card', [
            'pageTitle' => 'Moja članska kartica',
            'user' => $user,
            'activeLoans' => $activeLoans,
            'memberSince' => date('d.m.Y', strtotime($user->created_at)),
        ]);
    }
}
