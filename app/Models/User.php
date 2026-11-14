<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * User Model
 *
 * Represents all system users (super_admin, school_admin, teacher, student, etc.)
 */
class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'school_id',
        'role',
        'first_name',
        'last_name',
        'email',
        'phone',
        'username',
        'password',
        'avatar_path',
        'status',
        'email_verified_at',
        'email_verification_token',
        'password_reset_token',
        'password_reset_expires_at',
        'failed_login_attempts',
        'locked_until',
        'last_login_at',
    ];

    /**
     * Find a user by email or username.
     *
     * @return array<string,mixed>|null
     */
    public function findByIdentifier(string $identifier): ?array
    {
        $identifier = trim($identifier);

        return Database::fetch(
            "SELECT * FROM users WHERE (email = :id OR username = :id2) LIMIT 1",
            [':id' => $identifier, ':id2' => $identifier]
        );
    }

    /**
     * Update a user's password.
     */
    public function updatePassword(int $userId, string $plainPassword): void
    {
        $hashed = password_hash($plainPassword, PASSWORD_DEFAULT);
        Database::update(
            'users',
            ['password' => $hashed, 'password_reset_token' => null, 'password_reset_expires_at' => null],
            'id = :id',
            [':id' => $userId]
        );
    }

    /**
     * Reset failed login attempts for a user.
     */
    public function resetFailedLogins(int $userId): void
    {
        Database::update(
            'users',
            ['failed_login_attempts' => 0, 'locked_until' => null, 'status' => 'active'],
            'id = :id',
            [':id' => $userId]
        );
    }

    /**
     * Generate a password reset token for a user.
     */
    public function generatePasswordResetToken(string $email): ?string
    {
        $user = Database::fetch("SELECT * FROM users WHERE email = :email LIMIT 1", [':email' => $email]);

        if ($user === null) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        Database::update(
            'users',
            ['password_reset_token' => $token, 'password_reset_expires_at' => $expiresAt],
            'id = :id',
            [':id' => $user['id']]
        );

        return $token;
    }

    /**
     * Find a user by password reset token.
     *
     * @return array<string,mixed>|null
     */
    public function findByResetToken(string $token): ?array
    {
        return Database::fetch(
            "SELECT * FROM users WHERE password_reset_token = :token AND password_reset_expires_at > NOW() LIMIT 1",
            [':token' => $token]
        );
    }

    /**
     * Generate an email verification token.
     */
    public function generateEmailVerificationToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        Database::update('users', ['email_verification_token' => $token], 'id = :id', [':id' => $userId]);
        return $token;
    }

    /**
     * Verify a user's email.
     */
    public function verifyEmail(string $token): bool
    {
        $user = Database::fetch(
            "SELECT * FROM users WHERE email_verification_token = :token LIMIT 1",
            [':token' => $token]
        );

        if ($user === null) {
            return false;
        }

        Database::update(
            'users',
            ['email_verified_at' => date('Y-m-d H:i:s'), 'email_verification_token' => null],
            'id = :id',
            [':id' => $user['id']]
        );

        return true;
    }

    /**
     * Get users by school and role.
     *
     * @return array<int,array<string,mixed>>
     */
    public function getBySchoolAndRole(int $schoolId, string $role): array
    {
        return Database::fetchAll(
            "SELECT * FROM users WHERE school_id = :sid AND role = :role AND status = 'active' ORDER BY first_name, last_name",
            [':sid' => $schoolId, ':role' => $role]
        );
    }

    /**
     * Get the full name of the user.
     *
     * @param array<string,mixed> $user
     */
    public function fullName(array $user): string
    {
        return trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    }
}