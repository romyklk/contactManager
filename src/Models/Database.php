<?php
namespace App\Models;

use PDO;
/**
 * Classe Database
 * Gère la connexion unique à la base de données (Pattern Singleton)
 * Les paramètres de connexion sont définis directement ici.
 */
class Database
{
    // Paramètres de connexion (à adapter si nécessaire)
    private const DB_HOST = 'mysql';
    private const DB_NAME = 'contact_manager';
    private const DB_USER = 'root';
    private const DB_PASS = 'root';

    // Instance unique de la classe
    private static $instance = null;

    // Objet PDO
    private $connection;

    private function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4",
                self::DB_USER,
                self::DB_PASS
            );

            // Affiche les erreurs SQL sous forme d'exceptions
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    /**
     * Récupère l'instance unique de Database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Récupère l'objet PDO pour exécuter des requêtes
     */
    public function getConnection()
    {
        return $this->connection;
    }
}
