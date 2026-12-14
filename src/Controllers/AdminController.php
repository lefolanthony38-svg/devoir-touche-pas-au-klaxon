<?php

namespace App\Controllers;

use App\Models\Employe;
use App\Models\Agence;
use App\Models\Trajet;

class AdminController
{
    /**
     * Vérifie si l'utilisateur est un administrateur
     * Redirige vers la page d'accueil si ce n'est pas le cas
     */
    private function verifierAdmin(): void
    {
        if (!isset($_SESSION['user']) || !$_SESSION['user']['admin']) {
            $_SESSION['flash'] = 'Accès réservé à l\'administrateur.';
            header('Location: /');
            exit;
        }
    }
    /**
     * Affiche le tableau de bord de l'administrateur
     * @return string Le contenu HTML du tableau de bord
     */
    public function index(): string
    {
        $this->verifierAdmin();

        ob_start();
        require __DIR__ . '/../Views/admin/index.php';
        return ob_get_clean();
    }
    /**
     * Affiche la liste des utilisateurs
     * @return string Le contenu HTML de la liste des utilisateurs
     */
    public function utilisateurs(): string
    {
        $this->verifierAdmin();

        $employes = Employe::getAll();

        ob_start();
        require __DIR__ . '/../Views/admin/utilisateurs.php';
        return ob_get_clean();
    }
    /**
     * Affiche la liste des agences
     * @return string Le contenu HTML de la liste des agences
     */
    public function agences(): string
    {
        $this->verifierAdmin();

        $agences = Agence::getAgences();

        ob_start();
        require __DIR__ . '/../Views/admin/agences.php';
        return ob_get_clean();
    }
    /**
     * Crée une nouvelle agence
     */
    public function storeAgence(): void
    {
        $this->verifierAdmin();

        $nom = trim($_POST['nom'] ?? '');

        if ($nom === '') {
            $_SESSION['flash'] = 'Le nom de l\'agence est obligatoire.';
        } else {
            Agence::create($nom);
            $_SESSION['flash'] = 'L\'agence a bien été créée.';
        }

        header('Location: /admin/agences');
        exit;
    }
    /**
     * Supprime une agence
     * @param int $id L'ID de l'agence à supprimer
     */
    public function deleteAgence(int $id): void
    {
        $this->verifierAdmin();

        try {
            Agence::delete($id);
            $_SESSION['flash'] = 'L\'agence a bien été supprimée.';
        } catch (\PDOException $e) {
            $_SESSION['flash'] = 'Impossible de supprimer cette agence : des trajets l\'utilisent.';
        }

        header('Location: /admin/agences');
        exit;
    }
    /**
     * Met à jour une agence
     * @param int $id L'ID de l'agence à mettre à jour
     */
    public function updateAgence(int $id): void
    {
        $this->verifierAdmin();

        $nom = trim($_POST['nom'] ?? '');

        if ($nom === '') {
            $_SESSION['flash'] = 'Le nom de l\'agence est obligatoire.';
        } else {
            Agence::update($id, $nom);
            $_SESSION['flash'] = 'L\'agence a bien été renommée.';
        }

        header('Location: /admin/agences');
        exit;
    }
    /**
     * Affiche la liste des trajets
     * @return string Le contenu HTML de la liste des trajets
     */
    public function trajets(): string
    {
        $this->verifierAdmin();

        $trajets = Trajet::getAll();

        ob_start();
        require __DIR__ . '/../Views/admin/trajets.php';
        return ob_get_clean();
    }
    /**
     * Supprime un trajet
     * @param int $id L'ID du trajet à supprimer
     */
    public function deleteTrajet(int $id): void
    {
        $this->verifierAdmin();

        if (Trajet::deleteById($id)) {
            $_SESSION['flash'] = 'Le trajet a bien été supprimé.';
        } else {
            $_SESSION['flash'] = 'Suppression impossible.';
        }

        header('Location: /admin/trajets');
        exit;
    }
}
