<?php
namespace services;

class SessionService
{
    private static $instance = null;

    private function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function getInstance(): SessionService
    {
        if (!self::$instance) {
            self::$instance = new SessionService();
        }
        return self::$instance;
    }

    public function login($user)
    {
        $_SESSION['user'] = [
            'id' => $user->id,
            'username' => $user->username,
            'roles' => $user->roles
        ];
    }

    public function logout()
    {
        session_destroy();
    }

    public function getUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public function isAdmin(): bool
    {
        $user = $this->getUser();
        return $user && in_array('ROLE_ADMIN', $user['roles']);
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }
}
