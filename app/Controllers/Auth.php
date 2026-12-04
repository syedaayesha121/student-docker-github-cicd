<?php

namespace App\Controllers;

use App\Models\AdminModel;

/**
 * Auth Controller
 *
 * Handles Admin login and logout authentication.
 */
class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/login', [
            'title' => 'Admin Login',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[4]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login    = trim((string) $this->request->getPost('login'));
        $password = (string) $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin      = $adminModel->findByLogin($login);

        if (! $admin || ! password_verify($password, $admin['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid username/email or password.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn'    => true,
            'adminId'       => $admin['id'],
            'adminName'     => $admin['name'],
            'adminUsername' => $admin['username'],
            'adminEmail'    => $admin['email'],
        ]);

        return redirect()->to('/')->with('success', 'Welcome back, ' . $admin['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'You have been logged out safely.');
    }
}
