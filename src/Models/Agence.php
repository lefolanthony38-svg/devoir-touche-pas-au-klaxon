<?php

namespace App\Models;

class Agence {
    public static function getAgences(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT id_agence, nom FROM agence
            ORDER BY nom'
        );
        $agences = $stmt->fetchAll();

        return $agences;
    }
    public static function create(string $nom): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('INSERT INTO agence (nom) VALUES (:nom)');
    return $stmt->execute(['nom' => $nom]);
}

public static function update(int $idAgence, string $nom): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE agence SET nom = :nom WHERE id_agence = :id_agence');
    return $stmt->execute(['nom' => $nom, 'id_agence' => $idAgence]);
}

public static function delete(int $idAgence): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM agence WHERE id_agence = :id_agence');
    return $stmt->execute(['id_agence' => $idAgence]);
}
}