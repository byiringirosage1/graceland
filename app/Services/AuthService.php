<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Core\Session;

class AuthService
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function attempt(string $email, string $password, bool $remember = false): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user || !$this->users->verifyPassword($user, $password)) {
            return false;
        }
        if (($user['status'] ?? '') === 'banned') {
            return false;
        }
        if (($user['status'] ?? '') === 'inactive') {
            return false;
        }

        Session::regenerate();
        Session::set('user', $this->users->forSession($user));
        $this->users->recordLogin((int) $user['id'], $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->users->update((int) $user['id'], ['remember_token' => hash('sha256', $token)]);
            setcookie('remember_token', $token, [
                'expires' => time() + 60 * 60 * 24 * 30,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        return true;
    }

    public function register(array $data): int
    {
        $id = $this->users->createUser([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'country' => $data['country'] ?? null,
            'role_id' => 7,
            'status' => 'pending',
        ]);

        // Auto-login after register
        $user = $this->users->find($id);
        if ($user) {
            Session::regenerate();
            Session::set('user', $this->users->forSession($user));
        }

        return $id;
    }

    public function logout(): void
    {
        Session::remove('user');
        Session::destroy();
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }

    public function user(): ?array
    {
        return Session::get('user');
    }
}
