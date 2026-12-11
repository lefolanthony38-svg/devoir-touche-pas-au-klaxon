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
}