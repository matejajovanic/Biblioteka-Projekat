<?php

namespace App\Core;

class Session
{
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    public static function getFlash(string $type): ?string
    {
        $message = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $message;
    }

    public static function hasFlash(string $type): bool
    {
        return isset($_SESSION['flash'][$type]);
    }
}
