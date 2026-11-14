<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\User;

/**
 * ProfileController
 *
 * Handles user profile viewing, updating, and password changes.
 */
class ProfileController extends Controller
{
    /**
     * Show the user profile.
     */
    public function show(): void
    {
        $this->requireAuth();
        
        $auth = Auth::instance();
        $user = $auth->user();
        
        $this->view("profile/index", [
            "title" => "My Profile - " . config("APP_NAME"),
            "user" => $user,
        ]);
    }

    /**
     * Update the user profile.
     */
    public function update(): void
    {
        $this->requireAuth();
        
        $auth = Auth::instance();
        $userId = $auth->id();
        
        $firstName = $this->request->input("first_name", "");
        $lastName = $this->request->input("last_name", "");
        $email = $this->request->input("email", "");
        $phone = $this->request->input("phone", "");
        
        $errors = $this->validate(
            ["first_name" => $firstName, "last_name" => $lastName, "email" => $email],
            ["first_name" => "required", "last_name" => "required", "email" => "required|email"]
        );
        
        if (count($errors) > 0) {
            Session::flash("errors", $errors);
            $this->redirect("profile");
        }
        
        Database::update("users", [
            "first_name" => $firstName,
            "last_name" => $lastName,
            "email" => $email,
            "phone" => $phone,
        ], "id = :id", [":id" => $userId]);
        
        Session::flash("success", "Profile updated successfully.");
        $this->redirect("profile");
    }

    /**
     * Change the user password.
     */
    public function changePassword(): void
    {
        $this->requireAuth();
        
        $auth = Auth::instance();
        $userId = $auth->id();
        
        $currentPassword = $this->request->input("current_password", "");
        $newPassword = $this->request->input("new_password", "");
        $confirmPassword = $this->request->input("new_password_confirmation", "");
        
        $errors = $this->validate(
            ["current_password" => $currentPassword, "new_password" => $newPassword, "new_password_confirmation" => $confirmPassword],
            ["current_password" => "required", "new_password" => "required|min:8|confirmed"]
        );
        
        if (count($errors) > 0) {
            Session::flash("errors", $errors);
            $this->redirect("profile");
        }
        
        // Verify current password
        $user = Database::fetch("SELECT password FROM users WHERE id = :id", [":id" => $userId]);
        if ($user === null || !password_verify($currentPassword, $user["password"])) {
            Session::flash("error", "Current password is incorrect.");
            $this->redirect("profile");
        }
        
        // Update password
        $userModel = new User();
        $userModel->updatePassword($userId, $newPassword);
        
        Session::flash("success", "Password changed successfully.");
        $this->redirect("profile");
    }
}
