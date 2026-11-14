<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;
use App\Models\User;

/**
 * Auth
 *
 * Handles authentication, session-based user identity, remember-me,
 * and role-based access checks.
 */
class Auth
{
    private static ?Auth $instance = null;

    /** @var array<string,mixed>|null */
    private ?array $user = null;

    private function __construct()
    {
        $this->loadUserFromSession();
    }

    /**
     * Get the singleton Auth instance.
     */
    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Attempt to log in a user by email/username and password.
     *
     * @return array{success:bool,message?:string}
     */
    public function attempt(string $identifier, string $password, bool $remember = false): array
    {
        $userModel = new User();
        $user = $userModel->findByIdentifier($identifier);

        if ($user === null) {
            return ['success' => false, 'message' => 'Invalid credentials.'];
        }

        // Check account lock
        if (isset($user['status']) && $user['status'] === 'locked') {
            return ['success' => false, 'message' => 'Your account is locked. Please contact the administrator.'];
        }

        if (isset($user['status']) && $user['status'] === 'suspended') {
            return ['success' => false, 'message' => 'Your account has been suspended. Please contact the administrator.'];
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            $this->recordFailedLogin($user['id']);
            return ['success' => false, 'message' => 'Invalid credentials.'];
        }

        // Check if password needs rehash
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $userModel->updatePassword((int)$user['id'], $password);
        }

        // Reset failed login attempts
        $userModel->resetFailedLogins((int)$user['id']);

        // Log the successful login
        $this->recordSuccessfulLogin((int)$user['id']);

        // Set session
        Session::regenerate();
        Session::set('user_id', (int)$user['id']);
        Session::set('user_role', $user['role']);
        Session::set('school_id', $user['school_id'] ?? null);

        // Remember me
        if ($remember) {
            $this->setRememberMe((int)$user['id']);
        }

        $this->user = $user;
        return ['success' => true];
    }

    /**
     * Log the user out.
     */
    public function logout(): void
    {
        // Clear remember-me cookie
        if (isset($_COOKIE['remember_me'])) {
            $this->clearRememberMe();
        }

        Session::destroy();
        $this->user = null;
    }

    /**
     * Check if a user is logged in.
     */
    public function check(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Check if the user is a guest (not logged in).
     */
    public function guest(): bool
    {
        return !$this->check();
    }

    /**
     * Get the current user's ID.
     */
    public function id(): ?int
    {
        $id = Session::get('user_id');
        return $id !== null ? (int)$id : null;
    }

    /**
     * Get the current user's role.
     */
    public function role(): ?string
    {
        return Session::get('user_role');
    }

    /**
     * Get the current school ID.
     */
    public function schoolId(): ?int
    {
        $id = Session::get('school_id');
        return $id !== null ? (int)$id : null;
    }

    /**
     * Get the current user as an array.
     *
     * @return array<string,mixed>|null
     */
    public function user(): ?array
    {
        if ($this->user !== null) {
            return $this->user;
        }

        if (!$this->check()) {
            return null;
        }

        $userModel = new User();
        $this->user = $userModel->find($this->id());
        return $this->user;
    }

    /**
     * Check if the current user has one of the given roles.
     *
     * @param array<int,string>|string $roles
     */
    public function hasRole(array|string $roles): bool
    {
        $currentRole = $this->role();
        if ($currentRole === null) {
            return false;
        }
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($currentRole, $roles, true);
    }

    /**
     * Check if the current user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role() === 'super_admin';
    }

    /**
     * Load the user from the session or remember-me cookie.
     */
    private function loadUserFromSession(): void
    {
        if (Session::has('user_id')) {
            return;
        }

        // Try remember-me cookie
        if (isset($_COOKIE['remember_me'])) {
            $this->loginFromRememberMe();
        }
    }

    /**
     * Set a remember-me cookie.
     */
    private function setRememberMe(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);

        // Store in database
        Database::insert('remember_tokens', [
            'user_id' => $userId,
            'token' => $hashedToken,
            'expires_at' => date('Y-m-d H:i:s', time() + Config::getInt('REMEMBER_ME_DAYS', 30) * 86400),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Set cookie
        $days = Config::getInt('REMEMBER_ME_DAYS', 30);
        setcookie('remember_me', $token, [
            'expires' => time() + $days * 86400,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Attempt to log in from a remember-me cookie.
     */
    private function loginFromRememberMe(): void
    {
        $token = $_COOKIE['remember_me'];
        $hashedToken = hash('sha256', $token);

        $row = Database::fetch(
            "SELECT * FROM remember_tokens WHERE token = :token AND expires_at > NOW() LIMIT 1",
            [':token' => $hashedToken]
        );

        if ($row === null) {
            return;
        }

        $userModel = new User();
        $user = $userModel->find((int)$row['user_id']);

        if ($user === null || ($user['status'] ?? '') !== 'active') {
            return;
        }

        Session::regenerate();
        Session::set('user_id', (int)$user['id']);
        Session::set('user_role', $user['role']);
        Session::set('school_id', $user['school_id'] ?? null);
        $this->user = $user;
    }

    /**
     * Clear the remember-me cookie and token.
     */
    private function clearRememberMe(): void
    {
        $token = $_COOKIE['remember_me'];
        $hashedToken = hash('sha256', $token);

        Database::delete('remember_tokens', 'token = :token', [':token' => $hashedToken]);

        setcookie('remember_me', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
        ]);
    }

    /**
     * Record a failed login attempt and lock account if threshold exceeded.
     */
    private function recordFailedLogin(int $userId): void
    {
        $maxAttempts = Config::getInt('MAX_LOGIN_ATTEMPTS', 5);
        $lockoutMinutes = Config::getInt('LOCKOUT_MINUTES', 15);

        $userModel = new User();
        $user = $userModel->find($userId);

        if ($user === null) {
            return;
        }

        $attempts = (int)($user['failed_login_attempts'] ?? 0) + 1;
        $lockedUntil = null;

        if ($attempts >= $maxAttempts) {
            $lockedUntil = date('Y-m-d H:i:s', time() + $lockoutMinutes * 60);
            $userModel->update($userId, [
                'failed_login_attempts' => $attempts,
                'locked_until' => $lockedUntil,
                'status' => 'locked',
            ]);
        } else {
            $userModel->update($userId, [
                'failed_login_attempts' => $attempts,
            ]);
        }

        // Log the failed attempt
        Database::insert('login_logs', [
            'user_id' => $userId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'status' => 'failed',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Record a successful login.
     */
    private function recordSuccessfulLogin(int $userId): void
    {
        Database::insert('login_logs', [
            'user_id' => $userId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'status' => 'success',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Update last login
        Database::update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = :id', [':id' => $userId]);
    }
}