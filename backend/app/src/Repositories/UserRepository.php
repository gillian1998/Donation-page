<?php

namespace App\Repositories;

use App\Models\User;
use App\Services\Database;

class UserRepository implements IUserRepository
{
    private const TABLE = 'users';

    /**
     * @return User[]
     */
    public function getAll(): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->query('SELECT * FROM ' . self::TABLE);
        $users = [];

        foreach ($stmt->fetchAll() as $row) {
            $users[] = new User($row);
        }

        return $users;
    }

    public function getById(int $id): ?User
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? new User($row) : null;
    }

    public function getByEmail(string $email): ?User
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM ' . self::TABLE . ' WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        return $row ? new User($row) : null;
    }

    public function create(User $user): User
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO ' . self::TABLE . ' (email, password_hash, role) VALUES (?, ?, ?)'
        );

        $stmt->execute([
            $user->email,
            $user->password, // already hashed by AuthService before create() is called
            $user->role ?: 'user',
        ]);

        $user->id = (int)$pdo->lastInsertId();
        return $user;
    }

    public function update(User $user): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE ' . self::TABLE . ' SET username = ?, email = ?, password = ? WHERE id = ?'
        );

        return $stmt->execute([
            $user->username,
            $user->email,
            $user->password,
            $user->id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM ' . self::TABLE . ' WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
