<?php

namespace App\Controllers;

use App\Lib\ViewDispatcher;
use App\Models\User;

class AuthenticationController
{
    public function regFrom()
    {
        ViewDispatcher::getInstance()->render("regForm");
    }

    public function register()
    {
        $user = User::create($_POST["login"], $_POST["password"]);
        $_SESSION["msg"] = "User created";
        header("Location: /login");
    }

    public function loginFrom()
    {
        $msg = $_SESSION["msg"] ?? null;
        $error = $_SESSION["error"] ?? null;
        unset($_SESSION["msg"]);
        unset($_SESSION["error"]);
        ViewDispatcher::getInstance()->render("loginForm", [
            "msg" => $msg,
            "error" => $error
        ]);
    }

    public function login()
    {
        try {
            $user = User::findByLogin($_POST["login"]);
            $user->checkPassword($_POST["password"]);
            session_regenerate_id(true);
            $_SESSION["userId"] = $user->id;
            header("Location: /");
        } catch (\Exception $e) {
            $_SESSION["error"] = "Invalid credentials";
            header("Location: /login");
        }
    }

    public function changePasswordForm(): void
    {
        if (!isset($_SESSION["userId"])) {
            header("Location: /login");
            return;
        }

        $msg = $_SESSION["msg"] ?? null;
        $error = $_SESSION["error"] ?? null;
        unset($_SESSION["msg"], $_SESSION["error"]);

        ViewDispatcher::getInstance()->render("changePasswordForm", [
            "msg" => $msg,
            "error" => $error,
        ]);
    }

    public function changePassword(): void
    {
        if (!isset($_SESSION["userId"])) {
            header("Location: /login");
            return;
        }

        $currentPassword = $_POST["current_password"] ?? "";
        $newPassword = $_POST["new_password"] ?? "";

        if ($newPassword === "") {
            $_SESSION["error"] = "New password cannot be empty";
            header("Location: /change-pass");
            return;
        }

        try {
            $user = User::findById($_SESSION["userId"]);
            $user->changePassword($currentPassword, $newPassword);
            $_SESSION["msg"] = "Password changed successfully";
        } catch (\Exception $e) {
            $_SESSION["error"] = "Current password is incorrect";
        }

        header("Location: /change-pass");
    }

    public function logout()
    {
        session_destroy();
        header("Location: /login");
    }
}
