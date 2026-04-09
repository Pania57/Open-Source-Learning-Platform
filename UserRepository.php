<?php

require_once __DIR__ . '/database.php';

class UserRepository
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(string $name, string $email, string $password, string $role): ?int
    {
        $pdo = get_db_connection();

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role, status) 
             VALUES (:name, :email, :password, :role, :status)'
        );

        $ok = $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'password' => $hash,
            'role'     => $role,
            'status'   => 'active',
        ]);

        return $ok ? (int)$pdo->lastInsertId() : null;
    }
}


