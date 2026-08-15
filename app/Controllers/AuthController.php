<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;
use App\Services\AuthService;
use App\Services\MailService;
use App\Models\User;
use Core\Database;

class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        return $this->view('auth/login', [
            'title' => 'Login | Graceland Tourism',
            'layout_minimal' => true,
        ], 'layouts/auth');
    }

    public function login(Request $request): Response
    {
        try {
            $data = $this->validate($request, [
                'email' => 'required|email',
                'password' => 'required|min:6',
            ]);
        } catch (\Core\ValidationException $e) {
            throw $e;
        }

        $auth = new AuthService();
        if (!$auth->attempt($data['email'], $data['password'], (bool) $request->input('remember'))) {
            Session::flash('error', 'Invalid email or password.');
            Session::flash('old', ['email' => $data['email']]);
            return $this->redirect(url('/login'));
        }

        $user = Session::get('user');
        $intended = Session::get('url.intended');
        Session::remove('url.intended');

        if (in_array((int) $user['role_id'], [1, 2, 3, 4, 5, 6], true)) {
            return $this->redirect($intended && str_starts_with((string) $intended, '/admin') ? url($intended) : url('/admin'));
        }
        return $this->redirect($intended ? url($intended) : url('/dashboard'));
    }

    public function showRegister(Request $request): Response
    {
        return $this->view('auth/register', [
            'title' => 'Create Account | Graceland Tourism',
        ], 'layouts/auth');
    }

    public function register(Request $request): Response
    {
        $data = $this->validate($request, [
            'first_name' => 'required|min:2|max:100',
            'last_name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|max:30',
            'password' => 'required|min:8|confirmed',
            'country' => 'nullable|max:100',
        ]);

        $auth = new AuthService();
        $userId = $auth->register($data);

        $mail = new MailService();
        $mail->sendTemplate($data['email'], 'welcome', [
            'user_name' => $data['first_name'],
        ], $data['first_name']);

        // Create email verification token
        $token = bin2hex(random_bytes(32));
        Database::getInstance()->insert('email_verifications', [
            'user_id' => $userId,
            'token' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 86400),
        ]);

        Session::flash('success', 'Welcome to Graceland Tourism! Your account has been created.');
        return $this->redirect(url('/dashboard'));
    }

    public function logout(Request $request): Response
    {
        (new AuthService())->logout();
        return $this->redirect(url('/'));
    }

    public function showForgot(Request $request): Response
    {
        return $this->view('auth/forgot', [
            'title' => 'Forgot Password | Graceland Tourism',
        ], 'layouts/auth');
    }

    public function forgot(Request $request): Response
    {
        $data = $this->validate($request, ['email' => 'required|email']);
        $user = (new User())->findByEmail($data['email']);

        if ($user) {
            $token = bin2hex(random_bytes(32));
            Database::getInstance()->insert('password_resets', [
                'email' => $data['email'],
                'token' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 3600),
            ]);
            $resetUrl = url('/reset-password?token=' . $token . '&email=' . urlencode($data['email']));
            (new MailService())->sendTemplate($data['email'], 'password-reset', [
                'reset_url' => $resetUrl,
                'user_name' => $user['first_name'],
            ], $user['first_name']);
        }

        Session::flash('success', 'If that email exists, a reset link has been sent.');
        return $this->redirect(url('/forgot-password'));
    }

    public function showReset(Request $request): Response
    {
        return $this->view('auth/reset', [
            'title' => 'Reset Password | Graceland Tourism',
            'token' => $request->query('token'),
            'email' => $request->query('email'),
        ], 'layouts/auth');
    }

    public function reset(Request $request): Response
    {
        $data = $this->validate($request, [
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $row = Database::getInstance()->fetch(
            "SELECT * FROM password_resets WHERE email = ? AND token = ? AND expires_at > NOW() ORDER BY id DESC LIMIT 1",
            [$data['email'], hash('sha256', $data['token'])]
        );

        if (!$row) {
            Session::flash('error', 'Invalid or expired reset token.');
            return $this->redirect(url('/forgot-password'));
        }

        $userModel = new User();
        $user = $userModel->findByEmail($data['email']);
        if ($user) {
            $userModel->updatePassword((int) $user['id'], $data['password']);
            Database::getInstance()->delete('password_resets', 'email = ?', [$data['email']]);
        }

        Session::flash('success', 'Password updated. Please log in.');
        return $this->redirect(url('/login'));
    }
}
