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
            'nb_places_dispo'    => (int) ($_POST['nb_places_total'] ?? 0),
            'id_agence_depart'   => (int) ($_POST['id_agence_depart'] ?? 0),
            'id_agence_arrivee'  => (int) ($_POST['id_agence_arrivee'] ?? 0),
            'id_employe'         => $_SESSION['user']['id'],
        ];

        $erreur = null;

        if ($data['id_agence_depart'] === $data['id_agence_arrivee']) {
            $erreur = 'L\'agence d\'arrivée doit être différente de l\'agence de départ.';
        } elseif ($data['date_heure_arrivee'] <= $data['date_heure_depart']) {
            $erreur = 'L\'arrivée doit être après le départ.';
        } elseif ($data['nb_places_total'] < 1) {
            $erreur = 'Il faut au moins 1 place.';
        }

        if ($erreur !== null) {
            $_SESSION['flash'] = $erreur;
            header('Location: /trajet/creer');
            exit;
        }

        Trajet::create($data);

        $_SESSION['flash'] = 'Le trajet a bien été créé.';
        header('Location: /trajet/creer');
        exit;
    }

        public function delete(int $id): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /connexion');
            exit;
        }

        if (Trajet::delete($id, $_SESSION['user']['id'])) {
            $_SESSION['flash'] = 'Le trajet a bien été supprimé.';
        } else {
            $_SESSION['flash'] = 'Suppression impossible.';
        }

        header('Location: /');
        exit;
    }
public function edit(int $id): string
{
    if (!isset($_SESSION['user'])) {
        header('Location: /connexion');
        exit;
    }

    $trajet = Trajet::getById($id, $_SESSION['user']['id']);

    if ($trajet === false) {
        $_SESSION['flash'] = 'Trajet introuvable.';
        header('Location: /');
        exit;
    }

    $agences = Agence::getAgences();

    ob_start();
    require __DIR__ . '/../Views/trajet/edit.php';
    return ob_get_clean();
}

public function update(int $id): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: /connexion');
        exit;
    }

    $data = [
        'date_heure_depart'  => $_POST['date_heure_depart'] ?? '',
        'date_heure_arrivee' => $_POST['date_heure_arrivee'] ?? '',
        'nb_places_total'    => (int) ($_POST['nb_places_total'] ?? 0),
        'nb_places_dispo'    => (int) ($_POST['nb_places_total'] ?? 0),
        'id_agence_depart'   => (int) ($_POST['id_agence_depart'] ?? 0),
        'id_agence_arrivee'  => (int) ($_POST['id_agence_arrivee'] ?? 0),
        'id_employe'         => $_SESSION['user']['id'],
    ];

        $erreur = null;

    if ($data['id_agence_depart'] === $data['id_agence_arrivee']) {
        $erreur = 'L\'agence d\'arrivée doit être différente de l\'agence de départ.';
    } elseif ($data['date_heure_arrivee'] <= $data['date_heure_depart']) {
        $erreur = 'L\'arrivée doit être après le départ.';
    } elseif ($data['nb_places_total'] < 1) {
        $erreur = 'Il faut au moins 1 place.';
    }

    if ($erreur !== null) {
        $_SESSION['flash'] = $erreur;
        header('Location: /trajet/modifier/' . $id);
        exit;
    }
    Trajet::update($id, $data);

    $_SESSION['flash'] = 'Le trajet a bien été mis à jour.';
    header('Location: /trajet/modifier/' . $id);
    exit;
}

}