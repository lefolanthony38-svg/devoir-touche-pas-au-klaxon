<?php

namespace App\Controllers;

use App\Models\Trajet;

class AccueilController
{
    public function index()
    {
        try {
            $trajets = Trajet::getDisponibles();
            return 'Trajets en base : ' . count($trajets);
        } catch (\PDOException $e) {
            error_log('Erreur de base de données : ' . $e->getMessage());
            return 'Service indisponible, veuillez réessayer plus tard.';
        }
    }
}