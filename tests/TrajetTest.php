<?php

use PHPUnit\Framework\TestCase;
use App\Models\Trajet;
use App\Models\Database;

class TrajetTest extends TestCase
{
    protected function setUp(): void
    {
        Database::getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        Database::getConnection()->rollBack();
    }

    public function testCreate(): void
    {
        $resultat = Trajet::create([
            'date_heure_depart'  => '2027-01-10 08:00:00',
            'date_heure_arrivee' => '2027-01-10 10:00:00',
            'nb_places_total'    => 4,
            'nb_places_dispo'    => 4,
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'id_employe'         => 1,
        ]);

        $this->assertTrue($resultat);
    }
        public function testDelete(): void
    {
        Trajet::create([
            'date_heure_depart'  => '2027-01-10 08:00:00',
            'date_heure_arrivee' => '2027-01-10 10:00:00',
            'nb_places_total'    => 4,
            'nb_places_dispo'    => 4,
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'id_employe'         => 1,
        ]);
        $id = (int) Database::getConnection()->lastInsertId();

        $resultat = Trajet::delete($id, 1);

        $this->assertTrue($resultat);
    }

    public function testUpdate(): void
    {
        Trajet::create([
            'date_heure_depart'  => '2027-01-10 08:00:00',
            'date_heure_arrivee' => '2027-01-10 10:00:00',
            'nb_places_total'    => 4,
            'nb_places_dispo'    => 4,
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'id_employe'         => 1,
        ]);
        $id = (int) Database::getConnection()->lastInsertId();

        $resultat = Trajet::update($id, [
            'date_heure_depart'  => '2027-01-10 08:00:00',
            'date_heure_arrivee' => '2027-01-10 10:00:00',
            'nb_places_total'    => 4,
            'nb_places_dispo'    => 2,
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'id_employe'         => 1,
        ]);

        $this->assertTrue($resultat);
    }

    public function testDeletebyId(): void
    {
        Trajet::create([
            'date_heure_depart'  => '2027-01-10 08:00:00',
            'date_heure_arrivee' => '2027-01-10 10:00:00',
            'nb_places_total'    => 4,
            'nb_places_dispo'    => 4,
            'id_agence_depart'   => 1,
            'id_agence_arrivee'  => 2,
            'id_employe'         => 1,
        ]);
        $id = (int) Database::getConnection()->lastInsertId();

        $resultat = Trajet::deleteById($id);

        $this->assertTrue($resultat);
    }

}