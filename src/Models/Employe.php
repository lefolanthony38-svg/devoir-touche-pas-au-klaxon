<?php

namespace App\Models;

class Employe {
    public static function getByEmail(string $email): array|false
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM employe WHERE email = :email'
        );
        $stmt->execute([
            'email' => $email
        ]);
        $employe = $stmt->fetch();

        return $employe;
    }

    public static function getAll(): array
{
    $pdo = Database::getConnection();
    $stmt = $pdo->query(
        'SELECT nom, prenom, email, telephone, admin
         FROM employe
         ORDER BY nom, prenom'
    );

    return $stmt->fetchAll();
}
}