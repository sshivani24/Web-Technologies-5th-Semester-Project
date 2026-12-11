<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->request->getMethod(true) === 'POST') {

            $username = trim($this->request->getPost('username'));
            $password = $this->request->getPost('password');

            $model = new UserModel();
            $user = $model->where('username', $username)->first();

            if ($user && password_verify($password, $user['password'])) {

                session()->regenerate();

                session()->set([
                    'user_id'  => $user['id'],
                    'username' => $user['username'],
                    'logged_in' => true
                ]);

                return redirect()->to('/');
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid username or password.');
        }

        return view('login');
    }

    public function register()
    {
        if ($this->request->getMethod(true) === 'POST') {

            $username = trim($this->request->getPost('username'));
            $password = $this->request->getPost('password');

            if (strlen($username) < 3 || strlen($password) < 8) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Username must have at least 3 characters and password at least 8 characters.');
            }

            $model = new UserModel();

            $existingUser = $model->where('username', $username)->first();

            if ($existingUser) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Username already exists.');
            }

            $model->insert([
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            return redirect()->to('/login')
                ->with('success', 'Registration successful. Please log in.');
        }

        return view('register');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}