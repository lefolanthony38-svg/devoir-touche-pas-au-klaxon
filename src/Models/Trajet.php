<?php

namespace App\Models;

class Trajet

{
    /**
     * Récupère tous les trajets disponibles (avec des places disponibles et une date de départ future)
     * @return array Un tableau associatif contenant les trajets disponibles
     */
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
    /**
     * Crée un nouveau trajet
     * @param array $data Un tableau associatif contenant les données du trajet
     * @return bool true si le trajet a été créé, false sinon
     */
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
    /**
     * Supprime un trajet
     * @param int $idTrajet L'ID du trajet à supprimer
     * @param int $idEmploye L'ID de l'employé qui a créé le trajet
     * @return bool true si le trajet a été supprimé, false sinon
     */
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
    /**
     * Récupère un trajet par son ID et l'ID de l'employé qui l'a créé
     * @param int $idTrajet L'ID du trajet
     * @param int $idEmploye L'ID de l'employé qui a créé le trajet
     * @return array|false Le trajet trouvé ou false s'il n'existe pas
     */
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
    /**
     * Met à jour un trajet
     * @param int $idTrajet L'ID du trajet à mettre à jour
     * @param array $data Un tableau associatif contenant les données du trajet
     * @return bool true si le trajet a été mis à jour, false sinon
     */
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
    /**
     * Récupère tous les trajets
     * @return array Un tableau associatif contenant tous les trajets
     */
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
    /**
     * Supprime un trajet par son ID
     * @param int $idTrajet L'ID du trajet à supprimer
     * @return bool true si le trajet a été supprimé, false sinon
     */
    public static function deleteById(int $idTrajet): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM trajet WHERE id_trajet = :id_trajet');
        return $stmt->execute(['id_trajet' => $idTrajet]);
    }
}
