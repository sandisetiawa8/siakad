<?php
declare(strict_types=1);

namespace App\Models;

final class User extends BaseModel
{
    protected $table = 'users';
    protected $fillable = ['nama', 'username', 'password', 'role', 'is_active', 'last_login'];

    /** @return array<string,mixed>|null */
    public function findActiveByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM users WHERE username = :username AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function touchLastLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login = :now WHERE id = :id');
        $stmt->execute([':now' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    public function updatePassword(int $id, string $plainPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');

        return $stmt->execute([
            ':password' => password_hash($plainPassword, PASSWORD_BCRYPT),
            ':id'       => $id,
        ]);
    }
}
