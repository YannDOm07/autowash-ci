<?php
/**
 * Auth - Gestion des sessions et sécurité AutoWash CI
 */
class Auth
{

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $user): void
    {
        self::startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['loggedIn'] = true;
    }

    public static function logout(): void
    {
        self::startSession();
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        self::startSession();
        return isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true;
    }

    public static function getUser(): ?array
    {
        if (!self::isLoggedIn())
            return null;
        return [
            'id' => $_SESSION['user_id'],
            'nom' => $_SESSION['user_nom'],
            'role' => $_SESSION['user_role'],
            'email' => $_SESSION['user_email'],
        ];
    }

    public static function getRole(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::getRole() === 'admin';
    }

    public static function isCaissier(): bool
    {
        return in_array(self::getRole(), ['admin', 'caissier']);
    }

    public static function isClient(): bool
    {
        return self::getRole() === 'client';
    }

    // Middleware - redirige si non connecté
    public static function require(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'login');
            exit();
        }
    }

    // Middleware - redirige si pas admin
    public static function requireAdmin(): void
    {
        self::require();
        if (!self::isAdmin()) {
            header('Location: ' . BASE_URL . 'dashboard');
            exit();
        }
    }

    // Middleware - redirige si pas au moins caissier
    public static function requireCaissier(): void
    {
        self::require();
        if (!self::isCaissier()) {
            header('Location: ' . BASE_URL . 'portail');
            exit();
        }
    }

    // Génère un token CSRF
    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Vérifie le token CSRF
    public static function verifyCsrfToken(string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Hash du mot de passe
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    // Vérification du mot de passe
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    // Redirection selon le rôle après login
    public static function redirectByRole(): void
    {
        switch (self::getRole()) {
            case 'admin':
                header('Location: ' . BASE_URL . 'dashboard');
                break;
            case 'caissier':
                header('Location: ' . BASE_URL . 'dashboard');
                break;
            case 'client':
                header('Location: ' . BASE_URL . 'portail/mon-espace');
                break;
            default:
                header('Location: ' . BASE_URL . 'login');
        }
        exit();
    }
}
