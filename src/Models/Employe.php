<?php

namespace App\Models;

class Employe
{
    /**
     * Récupère un employé par son email
     * @param string $email L'email de l'employé
     * @return array|false Un tableau associatif contenant les informations de l'employé ou false si non trouvé
     */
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
    /**
     * Récupère tous les employés
     * @return array Un tableau associatif contenant tous les employés
     */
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
