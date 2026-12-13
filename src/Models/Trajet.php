<?php

namespace App\Models;

class Trajet
{
    public static function getDisponibles(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT trajet.*,
       dep.nom AS ville_depart,
       arr.nom AS ville_arrivee,
       emp.prenom, emp.nom, emp.email, emp.telephone
                FROM trajet
                JOIN agence dep ON dep.id_agence = trajet.id_agence_depart
                JOIN agence arr ON arr.id_agence = trajet.id_agence_arrivee
                JOIN employe emp ON emp.id_employe = trajet.id_employe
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

        public static function delete(int $idTrajet, int $idEmploye): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM trajet
             WHERE id_trajet = :id_trajet
             AND id_employe = :id_employe'
        );

        $stmt->execute([
            'id_trajet'  => $idTrajet,
            'id_employe' => $idEmploye,
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function getById(int $idTrajet, int $idEmploye): array|false
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT * FROM trajet
         WHERE id_trajet = :id_trajet
         AND id_employe = :id_employe'
    );

    $stmt->execute([
        'id_trajet'  => $idTrajet,
        'id_employe' => $idEmploye,
    ]);

    return $stmt->fetch();
}

public static function update(int $idTrajet, array $data): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'UPDATE trajet SET
            date_heure_depart  = :date_heure_depart,
            date_heure_arrivee = :date_heure_arrivee,
            nb_places_total    = :nb_places_total,
            nb_places_dispo    = :nb_places_dispo,
            id_agence_depart   = :id_agence_depart,
            id_agence_arrivee  = :id_agence_arrivee
         WHERE id_trajet = :id_trajet
         AND id_employe = :id_employe'
    );

    $data['id_trajet'] = $idTrajet;

    return $stmt->execute($data);
}

public static function getAll(): array
{
    $pdo = Database::getConnection();
    $stmt = $pdo->query(
        'SELECT trajet.*, dep.nom AS ville_depart, arr.nom AS ville_arrivee,
                emp.prenom, emp.nom
         FROM trajet
         JOIN agence dep ON dep.id_agence = trajet.id_agence_depart
         JOIN agence arr ON arr.id_agence = trajet.id_agence_arrivee
         JOIN employe emp ON emp.id_employe = trajet.id_employe
         ORDER BY date_heure_depart'
    );
    return $stmt->fetchAll();
}

public static function deleteById(int $idTrajet): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('DELETE FROM trajet WHERE id_trajet = :id_trajet');
    return $stmt->execute(['id_trajet' => $idTrajet]);
}

}