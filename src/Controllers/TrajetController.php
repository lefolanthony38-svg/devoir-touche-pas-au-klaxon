<?php

namespace App\Controllers;

use App\Models\Agence;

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
}