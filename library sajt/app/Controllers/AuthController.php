<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Mailer;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('');
        }
        $this->view('auth.login', [
            'pageTitle' => 'Prijava',
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function login(): void
    {
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev. Pokušajte ponovo.');
            $this->redirect('login');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $errors = [];
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Unesite ispravnu email adresu.';
        }
        if (empty($password)) {
            $errors[] = 'Unesite lozinku.';
        }

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $this->redirect('login');
        }

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            Session::setFlash('error', 'Pogrešna email adresa ili lozinka.');
            $this->redirect('login');
        }

        if (!$user->is_active) {
            Session::setFlash('error', 'Vaš nalog nije aktiviran. Proverite email za aktivacioni link.');
            $this->redirect('login');
        }

        if ($user->is_blocked) {
            Session::setFlash('error', 'Vaš nalog je blokiran. Razlog: ' . ($user->block_reason ?? 'Nije naveden'));
            $this->redirect('login');
        }

        Auth::login($user);

        // Redirect based on role
        if ($user->role === 'admin') {
            $this->redirect('admin');
        } elseif ($user->role === 'librarian') {
            $this->redirect('librarian');
        } else {
            $this->redirect('');
        }
    }

    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirect('');
        }
        $this->view('auth.register', [
            'pageTitle' => 'Registracija',
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function register(): void
    {
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('register');
        }

        $data = [
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'phone' => htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
        ];

        $errors = [];

        if (empty($data['first_name']) || strlen($data['first_name']) < 2) {
            $errors[] = 'Ime mora imati najmanje 2 karaktera.';
        }
        if (empty($data['last_name']) || strlen($data['last_name']) < 2) {
            $errors[] = 'Prezime mora imati najmanje 2 karaktera.';
        }
        if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Unesite ispravnu email adresu.';
        }
        if (strlen($data['password']) < 8) {
            $errors[] = 'Lozinka mora imati najmanje 8 karaktera.';
        }
        if ($data['password'] !== $data['password_confirm']) {
            $errors[] = 'Lozinke se ne podudaraju.';
        }

        // Check if email already exists
        if ($data['email'] && User::findByEmail($data['email'])) {
            $errors[] = 'Korisnik sa ovom email adresom već postoji.';
        }

        if ($errors) {
            Session::setFlash('error', implode('<br>', $errors));
            $_SESSION['old_input'] = $data;
            $this->redirect('register');
        }

        $data['activation_token'] = bin2hex(random_bytes(32));
        $userId = User::create($data);

        // Send activation email
        Mailer::sendActivation($data['email'], $data['first_name'], $data['activation_token']);

        Session::setFlash('success', 'Registracija je uspešna! Proverite vaš email za aktivacioni link.');
        unset($_SESSION['old_input']);
        $this->redirect('login');
    }

    public function activate(): void
    {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            Session::setFlash('error', 'Nevažeći aktivacioni link.');
            $this->redirect('login');
        }

        $user = User::findByActivationToken($token);
        if (!$user) {
            Session::setFlash('error', 'Nevažeći ili istekli aktivacioni link.');
            $this->redirect('login');
        }

        User::activate($user->id);
        Session::setFlash('success', 'Vaš nalog je uspešno aktiviran! Možete se prijaviti.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }

    public function forgotForm(): void
    {
        $this->view('auth.forgot-password', [
            'pageTitle' => 'Zaboravljena lozinka',
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function forgotPassword(): void
    {
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('forgot-password');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $user = User::findByEmail($email);

        // Always show success message to prevent email enumeration
        if ($user && $user->is_active) {
            $token = bin2hex(random_bytes(32));
            User::setResetToken($user->id, $token);
            Mailer::sendPasswordReset($email, $user->first_name, $token);
        }

        Session::setFlash('success', 'Ako nalog sa tom email adresom postoji, poslaćemo vam link za promenu lozinke.');
        $this->redirect('login');
    }

    public function resetForm(): void
    {
        $token = $_GET['token'] ?? '';
        if (empty($token) || !User::findByResetToken($token)) {
            Session::setFlash('error', 'Nevažeći ili istekli link za promenu lozinke.');
            $this->redirect('login');
        }

        $this->view('auth.reset-password', [
            'pageTitle' => 'Nova lozinka',
            'token' => $token,
            'csrf_token' => $this->csrf(),
        ]);
    }

    public function resetPassword(): void
    {
        if (!$this->verifyCsrf()) {
            Session::setFlash('error', 'Nevažeći zahtev.');
            $this->redirect('login');
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $user = User::findByResetToken($token);
        if (!$user) {
            Session::setFlash('error', 'Nevažeći ili istekli link.');
            $this->redirect('login');
        }

        if (strlen($password) < 8) {
            Session::setFlash('error', 'Lozinka mora imati najmanje 8 karaktera.');
            $this->redirect('reset-password?token=' . $token);
        }

        if ($password !== $passwordConfirm) {
            Session::setFlash('error', 'Lozinke se ne podudaraju.');
            $this->redirect('reset-password?token=' . $token);
        }

        User::updatePassword($user->id, $password);
        Session::setFlash('success', 'Lozinka je uspešno promenjena. Možete se prijaviti.');
        $this->redirect('login');
    }
}
