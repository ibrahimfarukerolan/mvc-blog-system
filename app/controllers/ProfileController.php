<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/User.php';

class ProfileController extends Controller
{
    public function changePassword()
    {
        Middleware::requireLogin();

        $this->view('profile/change-password');
    }

    public function updatePassword()
    {
        Middleware::requireLogin();

        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        $userModel = new User();
        $user = $userModel->findByEmail($_SESSION['user']['email']);

        if (!password_verify($currentPassword, $user['password'])) {
            Session::setFlash('error', 'Current password is incorrect.');
            header("Location: /mvc-blog-system/public/index.php/profile/change-password");
            exit;
        }

        if (strlen($newPassword) < 6) {
            Session::setFlash('error', 'New password must be at least 6 characters.');
            header("Location: /mvc-blog-system/public/index.php/profile/change-password");
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            Session::setFlash('error', 'New passwords do not match.');
            header("Location: /mvc-blog-system/public/index.php/profile/change-password");
            exit;
        }

        $userModel->updatePassword($_SESSION['user']['id'], $newPassword);

        Session::setFlash('success', 'Password updated successfully.');

        header("Location: /mvc-blog-system/public/index.php");
        exit;
    }
}