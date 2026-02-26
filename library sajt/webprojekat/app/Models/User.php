<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findById(int $id): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM users WHERE id = ?", [$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByActivationToken(string $token): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM users WHERE activation_token = ?", [$token]);
        return $stmt->fetch() ?: null;
    }

    public static function findByResetToken(string $token): ?object
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM users WHERE reset_token = ? AND reset_token_expires > NOW()", [$token]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO users (email, password, first_name, last_name, phone, activation_token)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['first_name'],
                $data['last_name'],
                $data['phone'] ?? null,
                $data['activation_token']
            ]
        );
        return (int) $db->lastInsertId();
    }

    public static function activate(int $id): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE users SET is_active = 1, activation_token = NULL WHERE id = ?", [$id]);
    }

    public static function updateProfile(int $id, array $data): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE users SET first_name = ?, last_name = ?, phone = ?, address = ? WHERE id = ?",
            [$data['first_name'], $data['last_name'], $data['phone'] ?? null, $data['address'] ?? null, $id]
        );
    }

    public static function updatePassword(int $id, string $password): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?",
            [password_hash($password, PASSWORD_BCRYPT), $id]
        );
    }

    public static function setResetToken(int $id, string $token): void
    {
        $db = Database::getInstance();
        $db->query(
            "UPDATE users SET reset_token = ?, reset_token_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?",
            [$token, $id]
        );
    }

    public static function block(int $id, string $reason): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE users SET is_blocked = 1, block_reason = ? WHERE id = ?", [$reason, $id]);
    }

    public static function unblock(int $id): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE users SET is_blocked = 0, block_reason = NULL WHERE id = ?", [$id]);
    }

    public static function getAllMembers(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;

        $where = "WHERE role = 'user'";
        $params = [];

        if ($search) {
            $where .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $s = "%{$search}%";
            $params = [$s, $s, $s];
        }

        $countStmt = $db->query("SELECT COUNT(*) as total FROM users {$where}", $params);
        $total = $countStmt->fetch()->total;

        $params[] = $perPage;
        $params[] = $offset;
        $stmt = $db->query("SELECT * FROM users {$where} ORDER BY created_at DESC LIMIT ? OFFSET ?", $params);
        $users = $stmt->fetchAll();

        return ['users' => $users, 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public static function getLibrarians(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM users WHERE role = 'librarian' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function createLibrarian(array $data): int
    {
        $db = Database::getInstance();
        $db->query(
            "INSERT INTO users (email, password, first_name, last_name, role, is_active)
             VALUES (?, ?, ?, ?, 'librarian', 1)",
            [
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['first_name'],
                $data['last_name']
            ]
        );
        return (int) $db->lastInsertId();
    }

    public static function setActive(int $id, bool $active): void
    {
        $db = Database::getInstance();
        $db->query("UPDATE users SET is_active = ? WHERE id = ?", [(int) $active, $id]);
    }

    public static function countByRole(string $role): int
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM users WHERE role = ?", [$role]);
        return (int) $stmt->fetch()->cnt;
    }
}
