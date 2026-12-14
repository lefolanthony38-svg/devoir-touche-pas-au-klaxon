<?php

namespace App\Models;

class Agence
{
    /**
     * Récupère toutes les agences
     * @return array Un tableau associatif contenant toutes les agences
     */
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
    /**
     * Crée une nouvelle agence
     * @param string $nom Le nom de l'agence
     * @return bool true si l'agence a été créée, false sinon
     */
    public static function create(string $nom): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO agence (nom) VALUES (:nom)');
        return $stmt->execute(['nom' => $nom]);
    }
    /**
     * Met à jour le nom d'une agence
     * @param int $idAgence L'ID de l'agence à mettre à jour
     * @param string $nom Le nouveau nom de l'agence
     * @return bool true si l'agence a été mise à jour, false sinon
     */
    public static function update(int $idAgence, string $nom): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE agence SET nom = :nom WHERE id_agence = :id_agence');
        return $stmt->execute(['nom' => $nom, 'id_agence' => $idAgence]);
    }
    /**
     * Supprime une agence
     * @param int $idAgence L'ID de l'agence à supprimer
     * @return bool true si l'agence a été supprimée, false sinon
     */
    public static function delete(int $idAgence): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM agence WHERE id_agence = :id_agence');
        return $stmt->execute(['id_agence' => $idAgence]);
    }
}
