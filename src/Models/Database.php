<?php

namespace App\Models;

use PDO;

class Database
{
    /**
     * @var PDO|null L'instance de connexion à la base de données
     */
    private static ?PDO $pdo = null;
    /**
     * Récupère l'instance de connexion à la base de données
     * @return PDO L'instance de connexion à la base de données
     */
    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../../config/config.php';

            self::$pdo = new PDO(
                'mysql:host=' . $config['host'] . ';dbname=' . $config['dbname'] . ';charset=utf8mb4',
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return self::$pdo;
    }
}
