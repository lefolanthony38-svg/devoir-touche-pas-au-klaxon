<?php

namespace App\Controllers;

use App\Models\Agence;
use App\Models\Trajet;

class TrajetController
{
    /**
     * Affiche le formulaire de création d'un trajet
     * @return string Le contenu HTML du formulaire de création
     */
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
    /**
     * Traite la soumission du formulaire de création d'un trajet
     */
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
    /**
     * Supprime un trajet
     * @param int $id L'ID du trajet à supprimer
     */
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
    /**
     * Affiche le formulaire de modification d'un trajet
     * @param int $id L'ID du trajet à modifier
     * @return string Le contenu HTML du formulaire de modification
     */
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

    /**
     * Traite la soumission du formulaire de modification d'un trajet
     * @param int $id L'ID du trajet à modifier
     */
    public function update(int $id): void
    {

        // 1. L'utilisateur doit être connecté

        if (!isset($_SESSION['user'])) {
            header('Location: /connexion');
            exit;
        }

        // 2. On récupère le trajet AVANT modification (seulement s'il appartient à l'utilisateur)

        $ancien = Trajet::getById($id, $_SESSION['user']['id']);
        if ($ancien === false) {
            $_SESSION['flash'] = 'Trajet introuvable.';
            header('Location: /');
            exit;
        }

        // 3. On lit le formulaire
        $data = [
            'date_heure_depart'  => $_POST['date_heure_depart'] ?? '',
            'date_heure_arrivee' => $_POST['date_heure_arrivee'] ?? '',
            'nb_places_total'    => (int) ($_POST['nb_places_total'] ?? 0),
            'id_agence_depart'   => (int) ($_POST['id_agence_depart'] ?? 0),
            'id_agence_arrivee'  => (int) ($_POST['id_agence_arrivee'] ?? 0),
            'id_employe'         => $_SESSION['user']['id'],
        ];

        // 4. On garde les places déjà réservées

        $placesPrises = $ancien['nb_places_total'] - $ancien['nb_places_dispo'];
        $data['nb_places_dispo'] = $data['nb_places_total'] - $placesPrises;

        // 5. Validations

        $erreur = null;
        if ($data['id_agence_depart'] === $data['id_agence_arrivee']) {
            $erreur = 'L\'agence d\'arrivée doit être différente de l\'agence de départ.';
        } elseif ($data['date_heure_arrivee'] <= $data['date_heure_depart']) {
            $erreur = 'L\'arrivée doit être après le départ.';
        } elseif ($data['nb_places_total'] < 1) {
            $erreur = 'Il faut au moins 1 place.';
        } elseif ($data['nb_places_dispo'] < 0) {
            $erreur = 'Impossible : ' . $placesPrises . ' place(s) sont déjà réservées.';
        }
        if ($erreur !== null) {
            $_SESSION['flash'] = $erreur;
            header('Location: /trajet/modifier/' . $id);
            exit;
        }

        // 6. Enregistrement

        Trajet::update($id, $data);
        $_SESSION['flash'] = 'Le trajet a bien été mis à jour.';
        header('Location: /trajet/modifier/' . $id);
        exit;
    }
}
