<?php

namespace App\Controllers;

use App\Models\User;

class UsersController
{
    public function __construct()
    {
        if (!auth()) {
            redirect('/login');
            die;
        }
    }

    public function index()
    {
        $users = User::all();
        view('users/index', compact('users'));
    }

    public function view()
    {
        $user = $this->findUser();
        if ($user) {
            view('users/view', compact('user'));
        }
    }

    public function edit()
    {
        $user = $this->findUser();
        if (!$user) {
            return;
        }

        $email = $user->email;
        $error = null;
        view('users/edit', compact('user', 'email', 'error'));
    }

    public function update()
    {
        $user = $this->findUser();
        if (!$user) {
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            foreach (User::all() as $existingUser) {
                if ($existingUser->id != $user->id && strcasecmp($existingUser->email, $email) === 0) {
                    $error = 'Another user already uses this email address.';
                    break;
                }
            }
        }

        if ($error) {
            view('users/edit', compact('user', 'email', 'error'));
            return;
        }

        $user->email = $email;
        if ($password !== '') {
            $user->password = password_hash($password, PASSWORD_BCRYPT);
        }
        $user->save();

        redirect('/users/view?id=' . (int) $user->id);
    }

    public function confirmDelete()
    {
        $user = $this->findUser();
        if ($user) {
            $error = null;
            view('users/delete', compact('user', 'error'));
        }
    }

    public function destroy()
    {
        $user = $this->findUser();
        if (!$user) {
            return;
        }

        $currentUser = auth();
        if ($currentUser && $currentUser->id == $user->id) {
            $error = 'You cannot delete the account you are currently using.';
            view('users/delete', compact('user', 'error'));
            return;
        }

        $user->delete();
        redirect('/users');
    }

    private function findUser()
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if (!$id) {
            http_response_code(400);
            echo 'A valid user ID is required.';
            return null;
        }

        $user = User::find($id);
        if (!$user) {
            http_response_code(404);
            echo 'User not found.';
            return null;
        }

        return $user;
    }
}
