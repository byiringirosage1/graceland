<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected string $table = 'users';
    protected bool $softDeletes = true;
    protected array $fillable = [
        'uuid', 'role_id', 'first_name', 'last_name', 'email', 'phone', 'password',
        'avatar', 'country', 'city', 'address', 'date_of_birth', 'gender',
        'preferred_language', 'preferred_currency', 'email_verified_at',
        'two_factor_enabled', 'loyalty_points', 'referral_code', 'referred_by',
        'status', 'last_login_at', 'last_login_ip', 'remember_token',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function createUser(array $data): int
    {
        $data['uuid'] = $data['uuid'] ?? uuid();
        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
        $data['password'] = password_hash($data['password'], $algo);
        $data['referral_code'] = $data['referral_code'] ?? strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        $data['role_id'] = $data['role_id'] ?? 7;
        $data['status'] = $data['status'] ?? 'pending';
        return $this->create($data);
    }

    public function verifyPassword(array $user, string $password): bool
    {
        return password_verify($password, $user['password']);
    }

    public function updatePassword(int $id, string $password): int
    {
        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
        return $this->update($id, [
            'password' => password_hash($password, $algo),
        ]);
    }

    public function recordLogin(int $id, string $ip): void
    {
        $this->update($id, [
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }

    public function getFullName(array $user): string
    {
        return trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    }

    public function forSession(array $user): array
    {
        return [
            'id' => (int) $user['id'],
            'uuid' => $user['uuid'],
            'role_id' => (int) $user['role_id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'phone' => $user['phone'] ?? null,
            'avatar' => $user['avatar'] ?? null,
            'loyalty_points' => (int) ($user['loyalty_points'] ?? 0),
        ];
    }
}
