<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;

final class ProfileController extends AdminController
{
    public function edit(Request $request): Response|string
    {
        return $this->view('profile/edit', [
            'user' => Auth::user(),
        ], $this->takeErrors(), 'My profile');
    }

    public function update(Request $request): Response
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->redirect('admin/login');
        }
        $input = [
            'name' => $request->string('name'),
            'email' => strtolower($request->string('email')),
        ];
        $v = new Validator($input);
        $v->required('name', 'Name')->max('name', 120, 'Name')
            ->required('email', 'Email')->email('email', 'Email')->max('email', 190, 'Email');
        if ($input['email'] !== '' && User::emailExists($input['email'], (int) $user['id'])) {
            $v->addError('email', 'That email address is already registered.');
        }
        if ($v->fails()) {
            return $this->failBack('admin/profile', $v->errors(), $input);
        }

        User::updateProfile((int) $user['id'], $input['name'], $input['email']);
        Auth::clearCache();
        Session::remove('_old_input');
        Flash::success('Profile updated.');
        return $this->redirect('admin/profile');
    }

    public function password(Request $request): Response
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->redirect('admin/login');
        }
        $current = (string) $request->post('current_password', '');
        $password = (string) $request->post('password', '');
        $confirm = (string) $request->post('password_confirmation', '');
        $errors = [];

        if ($current === '' || !password_verify($current, (string) $user['password_hash'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'New password must be at least 8 characters.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'New password must not exceed 72 characters.';
        }
        if (!hash_equals($password, $confirm)) {
            $errors['password_confirmation'] = 'The new passwords do not match.';
        }
        if ($errors !== []) {
            return $this->failBack('admin/profile', $errors, []);
        }

        User::updatePassword((int) $user['id'], $password);
        Auth::clearCache();
        Session::remove('_old_input');
        Flash::success('Password changed.');
        return $this->redirect('admin/profile');
    }
}
