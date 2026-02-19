<?php
// app/controllers/AuthController.php

require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Auth.php';

class AuthController extends Controller {

    public function showLogin(array $params = []): void {
        // If already logged in, send to dashboard
        if (Auth::check()) {
            $this->redirect(Auth::dashboardUrl());
        }
        $this->view('shared/login', [
            'title'     => __('login_title'),
            'csrf'      => $this->csrfToken(),
            'flash'     => $this->getFlash(),
        ]);
    }

    public function login(array $params = []): void {
        $this->verifyCsrf();

        $email    = trim($this->input('email', ''));
        $password = $this->input('password', '');

        // Basic validation
        if (!$email || !$password) {
            $this->flash('error', __('invalid_credentials'));
            $this->redirect('login');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', __('invalid_credentials'));
            $this->redirect('login');
        }

        try {
            $success = Auth::attempt($email, $password);
        } catch (RuntimeException $e) {
            $this->flash('error', __($e->getMessage()));
            $this->redirect('login');
        }

        if (!$success) {
            // Throttle hint: in production add rate limiting here
            $this->flash('error', __('invalid_credentials'));
            $this->redirect('login');
        }

        // Redirect to role-specific dashboard
        $this->redirect(Auth::dashboardUrl());
    }

    public function logout(array $params = []): void {
        Auth::logout();
        $this->flash('success', 'You have been logged out successfully.');
        $this->redirect('login');
    }
}
