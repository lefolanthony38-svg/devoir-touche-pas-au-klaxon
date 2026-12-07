<?php

namespace App\Models;

class Trajet
{
    public static function getDisponibles(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT * FROM trajet
             WHERE nb_places_dispo > 0
             AND date_heure_depart > NOW()
             ORDER BY date_heure_depart'
        );
        return $stmt->fetchAll();
    }

}