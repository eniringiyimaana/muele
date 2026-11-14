<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\User;

/**
 * AuthController
 *
 * Handles user authentication: login, logout, password reset, email verification.
 */
class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): void
    {
        // Redirect to dashboard if already logged in
        if (Auth::instance()->check()) {
            $this->redirect('dashboard');
        }

        $this->view('auth/login', [
            'title' => 'Login - ' . config('APP_NAME'),
        ]);
    }

    /**
     * Process the login attempt.
     *
     * @param array<string,string> $params
     */
    public function login(array $params = []): void
    {
        $identifier = $this->request->input('identifier', '');
        $password = $this->request->input('password', '');
        $remember = (bool)$this->request->input('remember', false);

        $errors = $this->validate(
            ['identifier' => $identifier, 'password' => $password],
            ['identifier' => 'required', 'password' => 'required']
        );

        if (count($errors) > 0) {
            Session::flash('errors', $errors);
            Session::flash('old', ['identifier' => $identifier]);
            $this->redirect('auth/login');
        }

        $result = Auth::instance()->attempt($identifier, $password, $remember);

        if (!$result['success']) {
            Session::flash('error', $result['message'] ?? 'Login failed.');
            Session::flash('old', ['identifier' => $identifier]);
            $this->redirect('auth/login');
        }

        Session::flash('success', 'Welcome back! You have been logged in successfully.');
        $this->redirect('dashboard');
    }

    /**
     * Log the user out.
     */
    public function logout(): void
    {
        Auth::instance()->logout();
        Session::flash('success', 'You have been logged out successfully.');
        $this->redirect('auth/login');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPassword(): void
    {
        $this->view('auth/forgot-password', [
            'title' => 'Forgot Password - ' . config('APP_NAME'),
        ]);
    }

    /**
     * Send a password reset link.
     */
    public function sendResetLink(): void
    {
        $email = $this->request->input('email', '');

        $errors = $this->validate(
            ['email' => $email],
            ['email' => 'required|email']
        );

        if (count($errors) > 0) {
            Session::flash('errors', $errors);
            $this->redirect('auth/forgot-password');
        }

        $userModel = new User();
        $token = $userModel->generatePasswordResetToken($email);

        if ($token !== null) {
            // In a production system, send an email with the reset link.
            // For now, we store it in the session for display.
            $resetUrl = url('auth/reset-password?token=' . $token);
            Session::flash('info', "Password reset link generated. In production, an email would be sent to {$email}. Reset URL: {$resetUrl}");
        } else {
            // Don't reveal whether the email exists for security
            Session::flash('info', 'If the email exists in our system, a password reset link has been sent.');
        }

        $this->redirect('auth/forgot-password');
    }

    /**
     * Show the reset password form.
     */
    public function showResetPassword(): void
    {
        $token = $this->request->query('token', '');

        if ($token === '') {
            Session::flash('error', 'Invalid or missing reset token.');
            $this->redirect('auth/forgot-password');
        }

        $userModel = new User();
        $user = $userModel->findByResetToken($token);

        if ($user === null) {
            Session::flash('error', 'The reset token is invalid or has expired.');
            $this->redirect('auth/forgot-password');
        }

        $this->view('auth/reset-password', [
            'title' => 'Reset Password - ' . config('APP_NAME'),
            'token' => $token,
        ]);
    }

    /**
     * Reset the password.
     */
    public function resetPassword(): void
    {
        $token = $this->request->input('token', '');
        $password = $this->request->input('password', '');
        $passwordConfirmation = $this->request->input('password_confirmation', '');

        $errors = $this->validate(
            [
                'token' => $token,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'token' => 'required',
                'password' => 'required|min:8|confirmed',
            ]
        );

        if (count($errors) > 0) {
            Session::flash('errors', $errors);
            $this->redirect('auth/reset-password?token=' . urlencode($token));
        }

        $userModel = new User();
        $user = $userModel->findByResetToken($token);

        if ($user === null) {
            Session::flash('error', 'The reset token is invalid or has expired.');
            $this->redirect('auth/forgot-password');
        }

        $userModel->updatePassword((int)$user['id'], $password);

        Session::flash('success', 'Your password has been reset successfully. Please log in.');
        $this->redirect('auth/login');
    }

    /**
     * Verify a user's email.
     */
    public function verifyEmail(): void
    {
        $token = $this->request->query('token', '');

        if ($token === '') {
            Session::flash('error', 'Invalid verification token.');
            $this->redirect('auth/login');
        }

        $userModel = new User();
        $verified = $userModel->verifyEmail($token);

        if ($verified) {
            Session::flash('success', 'Your email has been verified successfully. Please log in.');
        } else {
            Session::flash('error', 'The verification token is invalid.');
        }

        $this->redirect('auth/login');
    }
}