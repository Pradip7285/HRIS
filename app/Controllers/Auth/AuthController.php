<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // -------------------------------------------------------
    // Login page
    // -------------------------------------------------------

    public function login(): string|ResponseInterface
    {
        if (session()->get('user_id')) {
            return redirect()->to('dashboard');
        }
        return view('auth/login');
    }

    // -------------------------------------------------------
    // Process login
    // -------------------------------------------------------

    public function doLogin(): ResponseInterface
    {
        $rules = [
            'login'    => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        // Find by email or username
        $user = $this->userModel->findByEmail($login)
             ?? $this->userModel->findByUsername($login);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials. Please try again.');
        }

        if (! $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Your account is inactive. Contact HR.');
        }

        // Load roles & permissions
        $userFull = $this->userModel->getUserWithRoles($user['id']);

        // Set session
        session()->set([
            'user_id'        => $user['id'],
            'company_id'     => $user['company_id'],
            'user'           => [
                'id'             => $user['id'],
                'username'       => $user['username'],
                'email'          => $user['email'],
                'full_name'      => $user['full_name'],
                'avatar'         => $user['avatar'],
                'is_super_admin' => (bool) $user['is_super_admin'],
                'company_id'     => $user['company_id'],
                'employee_id'    => $user['employee_id'],
            ],
            'permissions'    => $userFull['permissions'] ?? [],
            'roles'          => $userFull['roles'] ?? [],
            'logged_in'      => true,
        ]);

        $this->userModel->updateLastLogin($user['id']);

        return redirect()->to('dashboard');
    }

    // -------------------------------------------------------
    // Logout
    // -------------------------------------------------------

    public function logout(): ResponseInterface
    {
        session()->destroy();
        return redirect()->to('login')->with('success', 'You have been logged out successfully.');
    }

    // -------------------------------------------------------
    // Forgot password
    // -------------------------------------------------------

    public function forgotPassword(): string
    {
        return view('auth/forgot_password');
    }

    public function doForgotPassword(): ResponseInterface
    {
        $email = $this->request->getPost('email');
        $user  = $this->userModel->findByEmail($email);

        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $this->userModel->update($user['id'], [
                'reset_token'         => $token,
                'reset_token_expires' => $expires,
            ]);
            // TODO: Send email with reset link
        }

        return redirect()->to('forgot-password')
            ->with('success', 'If that email exists, a reset link has been sent.');
    }

    // -------------------------------------------------------
    // Reset password
    // -------------------------------------------------------

    public function resetPassword(string $token): string|ResponseInterface
    {
        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_token_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Invalid or expired reset link.');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    public function doResetPassword(string $token): ResponseInterface
    {
        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_token_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (! $user) {
            return redirect()->to('login')->with('error', 'Invalid or expired reset link.');
        }

        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('password_confirm');

        if ($password !== $confirm || strlen($password) < 8) {
            return redirect()->back()->with('error', 'Passwords do not match or are too short.');
        }

        $this->userModel->update($user['id'], [
            'password'            => password_hash($password, PASSWORD_DEFAULT),
            'reset_token'         => null,
            'reset_token_expires' => null,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('login')->with('success', 'Password reset successful. Please login.');
    }
}
