<?php

namespace App\Models;

class Trajet
{
    public static function getDisponibles(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT trajet.*, dep.nom AS ville_depart, arr.nom AS ville_arrivee
            FROM trajet
            JOIN agence dep ON dep.id_agence = trajet.id_agence_depart
            JOIN agence arr ON arr.id_agence = trajet.id_agence_arrivee
            WHERE nb_places_dispo > 0 AND date_heure_depart > NOW()
            ORDER BY date_heure_depart'
        );
        return $stmt->fetchAll();
    }

    public static function create(array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO trajet
                (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_dispo,
                 id_agence_depart, id_agence_arrivee, id_employe)
             VALUES
                (:date_heure_depart, :date_heure_arrivee, :nb_places_total, :nb_places_dispo,
                 :id_agence_depart, :id_agence_arrivee, :id_employe)'
        );

        return $stmt->execute($data);
    }
}