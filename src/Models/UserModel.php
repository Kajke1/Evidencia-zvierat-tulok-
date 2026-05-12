<?php

declare(strict_types=1);

namespace App\Models;


class UserModel extends BaseModel
{
    public function findByEmail(string $email): array|false
    {
        return $this->db->fetchOne(
            'SELECT * FROM users WHERE email = :email LIMIT 1',
            [':email' => $email]
        );
    }

    public function findByUsername(string $username): array|false
    {
        return $this->db->fetchOne(
            'SELECT * FROM users WHERE username = :username LIMIT 1',
            [':username' => $username]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->db->fetchOne(
            'SELECT id, username, email, role, created_at FROM users WHERE id = :id LIMIT 1',
            [':id' => $id]
        );
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            'SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC'
        );
    }

    public function create(string $username, string $email, string $plainPassword, string $role = 'staff'): int
    {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->query(
            'INSERT INTO users (username, email, password, role) VALUES (:u, :e, :p, :r)',
            [':u' => $username, ':e' => $email, ':p' => $hash, ':r' => $role]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updatePassword(int $id, string $plainPassword): bool
    {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $this->db->query(
            'UPDATE users SET password = :p WHERE id = :id',
            [':p' => $hash, ':id' => $id]
        );
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->query('DELETE FROM users WHERE id = :id', [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    
    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }
}
