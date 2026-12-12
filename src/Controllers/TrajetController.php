<?php

namespace App\Controllers;

use App\Models\Agence;
use App\Models\Trajet;

class TrajetController
{
    public function create(): string
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /connexion');
            exit;
        }

        $agences = Agence::getAgences();

        ob_start();
        require __DIR__ . '/../Views/trajet/create.php';
        return ob_get_clean();
    }

    public function store(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /connexion');
            exit;
        }

        $data = [
            'date_heure_depart'  => $_POST['date_heure_depart'] ?? '',
            'date_heure_arrivee' => $_POST['date_heure_arrivee'] ?? '',
            'nb_places_total'    => (int) ($_POST['nb_places_total'] ?? 0),
            'nb_places_dispo'    => (int) ($_POST['nb_places_total'] ?? 4),
            'id_agence_depart'   => (int) ($_POST['id_agence_depart'] ?? 0),
            'id_agence_arrivee'  => (int) ($_POST['id_agence_arrivee'] ?? 0),
            'id_employe'         => $_SESSION['user']['id'],
        ];

        Trajet::create($data);

        $_SESSION['flash'] = 'Le trajet a bien été créé.';
        header('Location: /trajet/creer');
        exit;
    }
}