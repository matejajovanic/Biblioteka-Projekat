<?php

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $pageTitle = $pageTitle ?? APP_NAME;

        include VIEWS_PATH . '/layouts/header.php';
        include VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        include VIEWS_PATH . '/layouts/footer.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
        exit;
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            Session::setFlash('error', 'Morate biti prijavljeni da biste pristupili ovoj stranici.');
            $this->redirect('login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();
        $user = Auth::user();

        $roles = ['admin' => 4, 'librarian' => 3, 'user' => 2];
        $requiredLevel = $roles[$role] ?? 0;
        $userLevel = $roles[$user->role] ?? 0;

        if ($userLevel < $requiredLevel) {
            http_response_code(403);
            $pageTitle = 'Pristup odbijen';
            include VIEWS_PATH . '/layouts/header.php';
            include VIEWS_PATH . '/errors/403.php';
            include VIEWS_PATH . '/layouts/footer.php';
            exit;
        }
    }

    protected function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}
