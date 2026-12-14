<?php

namespace App\Controllers;

use App\Models\Trajet;

class AccueilController
{
    /**
     * Affiche la page d'accueil avec les trajets disponibles
     * @return string Le contenu HTML de la page d'accueil
     */
    public function index()
    {
        try {
            $trajets = Trajet::getDisponibles();
            ob_start();
            require __DIR__ . '/../Views/accueil/index.php';
            return ob_get_clean();
        } catch (\PDOException $e) {
            error_log('Erreur de base de données : ' . $e->getMessage());
            return 'Service indisponible, veuillez réessayer plus tard.';
        }
    }
}
