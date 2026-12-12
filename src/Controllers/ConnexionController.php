<?php

namespace App\Controllers;

use App\Models\Employe;

class ConnexionController
{ 
    public function showLoginForm(): string
    {
        ob_start();
        require __DIR__ . '/../Views/connexion/login.php';
        return ob_get_clean();
    }

    public function login(): bool
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $employe = Employe::getByEmail($email);
                    
        if ($employe && password_verify($password, $employe['mot_de_passe'])) {
            $_SESSION['user'] = [
                'id' => $employe['id_employe'],
                'nom' => $employe['nom'],
                'email' => $employe['email'],
                'admin' => $employe['admin']
            ];
            return true;
        }

        return false;
    }
}