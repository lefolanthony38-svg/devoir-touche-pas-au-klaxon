<?php

namespace App\Controllers;

use App\Models\Employe;

class ConnexionController
{
    /**
     * Affiche le formulaire de connexion
     * @return string Le contenu HTML du formulaire de connexion
     */
    public function showLoginForm(): string
    {
        ob_start();
        require __DIR__ . '/../Views/connexion/login.php';
        return ob_get_clean();
    }
    /**
     * Traite la soumission du formulaire de connexion
     */
    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $employe = Employe::getByEmail($email);

        if ($employe && password_verify($password, $employe['mot_de_passe'])) {
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id'    => $employe['id_employe'],
                'nom'   => $employe['nom'],
                'prenom' => $employe['prenom'],
                'email' => $employe['email'],
                'telephone' => $employe['telephone'],
                'admin' => $employe['admin'],
            ];

            header('Location: /');
            exit;
        }
        $_SESSION['flash'] = 'Email ou mot de passe incorrect.';
        header('Location: /connexion'); // Redirige vers la page de connexion en cas d'échec
        exit;
    }
    /**
     * Déconnecte l'utilisateur
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /connexion');
        exit;
    }
}
