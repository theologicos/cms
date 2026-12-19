<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

final class AuthController extends AdminController
{
    public function loginForm(Request $request): Response|string
    {
        $errors = Session::pull('_errors', []);
        $content = \App\Core\View::render('admin/auth/login', [
            'errors' => is_array($errors) ? $errors : [],
        ]);
        return \App\Core\View::render('layouts/auth', [
            'title' => 'Sign in',
            'content' => $content,
            'settings' => \App\Services\NavigationService::settings(),
            'flashes' => Flash::pull(),
        ]);
    }

    public function login(Request $request): Response
    {
        $email = strtolower(trim((string) $request->post('email', '')));
        $password = (string) $request->post('password', '');
        $errors = [];

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }
        if ($errors !== []) {
            return $this->failBack('admin/login', $errors, ['email' => $email]);
        }

        if (Auth::tooManyAttempts()) {
            Flash::error('Too many sign-in attempts. Please wait a few minutes and try again.');
            return $this->failBack('admin/login', [], ['email' => $email]);
        }

        if (!Auth::attempt($email, $password)) {
            Auth::recordFailedAttempt();
            Flash::error('The email or password is incorrect.');
            return $this->failBack('admin/login', [], ['email' => $email]);
        }

        Auth::clearAttempts();
        Session::remove('_old_input');
        Flash::success('Welcome back, ' . (Auth::user()['name'] ?? 'admin') . '.');
        return $this->redirect('admin');
    }

    public function logout(Request $request): Response
    {
        Auth::logout();
        Flash::success('You have been signed out.');
        return $this->redirect('admin/login');
    }
}
