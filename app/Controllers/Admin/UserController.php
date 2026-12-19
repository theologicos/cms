<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;

final class UserController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('users/index', [
            'users' => Database::fetchAll('SELECT id, name, email, role, last_login_at, created_at FROM users ORDER BY id ASC'),
        ], [], 'Users');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('users/form', [
            'user' => null,
        ], $this->takeErrors(), 'New user');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        $user = User::findOrFail((int) $id);
        return $this->view('users/form', [
            'user' => $user,
        ], $this->takeErrors(), 'Edit user');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $password = (string) $request->post('password', '');
        $confirm = (string) $request->post('password_confirmation', '');
        $input = [
            'name' => $request->string('name'),
            'email' => strtolower($request->string('email')),
            'role' => $request->string('role', 'editor'),
            'password' => $password,
        ];

        $v = new Validator($input);
        $v->required('name', 'Name')->max('name', 120, 'Name')
            ->required('email', 'Email')->email('email', 'Email')->max('email', 190, 'Email')
            ->in('role', ['admin', 'editor'], 'Role');

        if ($input['email'] !== '' && User::emailExists($input['email'], $id)) {
            $v->addError('email', 'That email address is already registered.');
        }
        if ($id === null && $password === '') {
            $v->addError('password', 'Password is required.');
        }
        if ($password !== '') {
            if (strlen($password) < 8) {
                $v->addError('password', 'Password must be at least 8 characters.');
            }
            if (strlen($password) > 72) {
                $v->addError('password', 'Password must not exceed 72 characters.');
            }
            if (!hash_equals($password, $confirm)) {
                $v->addError('password_confirmation', 'The passwords do not match.');
            }
        }
        if ($v->fails()) {
            unset($input['password']);
            return $this->failBack($id ? 'admin/users/' . $id . '/edit' : 'admin/users/create', $v->errors(), $input);
        }

        $data = [
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => $input['role'],
        ];
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        Session::remove('_old_input');
        if ($id !== null) {
            // Never allow the last administrator to be demoted.
            $target = User::findOrFail($id);
            if ($target['role'] === 'admin' && $input['role'] !== 'admin') {
                $admins = Database::fetch("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'");
                if ((int) ($admins['c'] ?? 0) <= 1) {
                    Flash::error('At least one administrator account is required.');
                    return $this->redirect('admin/users/' . $id . '/edit');
                }
            }
            Database::update('users', $data, 'id = :id', ['id' => $id]);
            if ((int) $id === (int) Auth::id()) {
                Auth::clearCache();
            }
            Flash::success('User updated.');
            return $this->redirect('admin/users/' . $id . '/edit');
        }

        Database::insert('users', $data + ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        Flash::success('User created.');
        return $this->redirect('admin/users');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        $user = User::findOrFail((int) $id);
        if ((int) $id === (int) Auth::id()) {
            Flash::error('You cannot delete the account you are signed in with.');
            return $this->redirect('admin/users');
        }
        if (User::count() <= 1) {
            Flash::error('The final user account cannot be deleted.');
            return $this->redirect('admin/users');
        }
        if ($user['role'] === 'admin') {
            $admins = Database::fetch("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'");
            if ((int) ($admins['c'] ?? 0) <= 1) {
                Flash::error('At least one administrator account is required.');
                return $this->redirect('admin/users');
            }
        }
        User::deleteById((int) $id);
        Flash::success('User deleted.');
        return $this->redirect('admin/users');
    }
}
