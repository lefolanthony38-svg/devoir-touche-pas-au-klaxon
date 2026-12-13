<?php

namespace App\Controllers;
use App\Models\Employe;
use App\Models\Agence;
use App\Models\Trajet;

class AdminController
{
    private function verifierAdmin(): void
{
    if (!isset($_SESSION['user']) || !$_SESSION['user']['admin']) {
        $_SESSION['flash'] = 'Accès réservé à l\'administrateur.';
        header('Location: /');
        exit;
    }
}

public function index(): string
{
    $this->verifierAdmin();

    ob_start();
    require __DIR__ . '/../Views/admin/index.php';
    return ob_get_clean();
}

public function utilisateurs(): string
{
    $this->verifierAdmin();

    $employes = Employe::getAll();

    ob_start();
    require __DIR__ . '/../Views/admin/utilisateurs.php';
    return ob_get_clean();
}
public function agences(): string
{
    $this->verifierAdmin();

    $agences = Agence::getAgences();

    ob_start();
    require __DIR__ . '/../Views/admin/agences.php';
    return ob_get_clean();
}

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

public function trajets(): string
{
    $this->verifierAdmin();

    $trajets = Trajet::getAll();

    ob_start();
    require __DIR__ . '/../Views/admin/trajets.php';
    return ob_get_clean();
}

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