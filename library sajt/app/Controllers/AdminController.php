<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\Setting;
use App\Core\Database;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('admin');

        $db = Database::getInstance();

        // Monthly statistics for the chart
        $monthlyLoans = $db->query(
            "SELECT DATE_FORMAT(loan_date, '%Y-%m') as month, COUNT(*) as cnt
             FROM loans WHERE loan_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY month ORDER BY month ASC"
        )->fetchAll();

        $this->view('admin.dashboard', [
            'pageTitle' => 'Admin - Kontrolna tabla',
            'totalBooks' => Book::count(),
            'totalMembers' => User::countByRole('user'),
            'totalLibrarians' => User::countByRole('librarian'),
            'activeLoans' => Loan::countActive(),
            'overdueLoans' => Loan::countOverdue(),
            'totalLoans' => Loan::countTotal(),
            'pendingReservations' => Reservation::countPending(),
            'monthlyLoans' => $monthlyLoans,
        ]);
    }

    public function librarians(): void
    {
        $this->requireRole('admin');
        $librarians = User::getLibrarians();

        $this->view('admin.librarians', [
            'pageTitle' => 'Upravljanje bibliotekarima',
            'librarians' => $librarians,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function addLibrarianForm(): void
    {
        $this->requireRole('admin');
        $this->view('admin.librarian-form', [
            'pageTitle' => 'Dodaj bibliotekara',
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function addLibrarian(): void
    {
        $this->requireRole('admin');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('admin/librarians/add');
        }

        $data = [
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'password' => $_POST['password'] ?? '',
        ];

        $errors = [];
        if (empty($data['first_name'])) $errors[] = 'Ime je obavezno.';
        if (empty($data['last_name'])) $errors[] = 'Prezime je obavezno.';
        if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Unesite ispravnu email adresu.';
        }
        if (strlen($data['password']) < 8) $errors[] = 'Lozinka mora imati najmanje 8 karaktera.';
        if ($data['email'] && User::findByEmail($data['email'])) {
            $errors[] = 'Korisnik sa ovom email adresom već postoji.';
        }

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $_SESSION['old_input'] = $data;
            $this->redirect('admin/librarians/add');
        }

        User::createLibrarian($data);
        Session::setFlash('success', 'Bibliotekar je uspešno dodat.');
        unset($_SESSION['old_input']);
        $this->redirect('admin/librarians');
    }

    public function deactivateLibrarian(): void
    {
        $this->requireRole('admin');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('admin/librarians');
        }

        $id = (int)($_POST['user_id'] ?? 0);
        User::setActive($id, false);
        Session::setFlash('success', 'Bibliotekar je deaktiviran.');
        $this->redirect('admin/librarians');
    }

    public function activateLibrarian(): void
    {
        $this->requireRole('admin');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('admin/librarians');
        }

        $id = (int)($_POST['user_id'] ?? 0);
        User::setActive($id, true);
        Session::setFlash('success', 'Bibliotekar je aktiviran.');
        $this->redirect('admin/librarians');
    }

    public function statistics(): void
    {
        $this->requireRole('admin');
        $db = Database::getInstance();

        // Most borrowed books
        $popularBooks = $db->query(
            "SELECT b.title, b.author, COUNT(l.id) as loan_count
             FROM books b JOIN loans l ON b.id = l.book_id
             GROUP BY b.id ORDER BY loan_count DESC LIMIT 10"
        )->fetchAll();

        // Most active members
        $activeMembers = $db->query(
            "SELECT u.first_name, u.last_name, u.email, COUNT(l.id) as loan_count
             FROM users u JOIN loans l ON u.id = l.user_id
             WHERE u.role = 'user'
             GROUP BY u.id ORDER BY loan_count DESC LIMIT 10"
        )->fetchAll();

        // Category stats
        $categoryStats = $db->query(
            "SELECT c.name, COUNT(b.id) as book_count
             FROM categories c LEFT JOIN books b ON c.id = b.category_id
             GROUP BY c.id ORDER BY book_count DESC"
        )->fetchAll();

        // Monthly registrations
        $monthlyRegistrations = $db->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as cnt
             FROM users WHERE role = 'user' AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY month ORDER BY month ASC"
        )->fetchAll();

        $this->view('admin.statistics', [
            'pageTitle' => 'Statistike',
            'popularBooks' => $popularBooks,
            'activeMembers' => $activeMembers,
            'categoryStats' => $categoryStats,
            'monthlyRegistrations' => $monthlyRegistrations,
        ]);
    }

    public function settings(): void
    {
        $this->requireRole('admin');
        $settings = Setting::getAll();

        $this->view('admin.settings', [
            'pageTitle' => 'Podešavanja sistema',
            'settings' => $settings,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function updateSettings(): void
    {
        $this->requireRole('admin');
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('admin/settings');
        }

        $keys = [
            'library_name', 'working_hours', 'address', 'phone', 'email',
            'max_loans_per_user', 'loan_period_days', 'reservation_expiry_days',
            'penalty_per_day', 'membership_rules'
        ];

        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                $value = htmlspecialchars(trim($_POST[$key]), ENT_QUOTES, 'UTF-8');
                Setting::set($key, $value);
            }
        }

        Session::setFlash('success', 'Podešavanja su uspešno sačuvana.');
        $this->redirect('admin/settings');
    }
}
