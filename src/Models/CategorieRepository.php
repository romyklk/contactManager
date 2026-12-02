<?php

namespace App\Models;

use App\Models\Categorie;
use PDO;

class CategorieRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }


    // showCategories

    public function showCategories(): array
    {
        $sql = "SELECT * FROM categories ORDER BY nom ASC";
        $query = $this->db->prepare($sql);
        $query->execute();
        $categories = [];

        foreach ($query->fetchAll() as $row) {
            $categories[] = $this->hydrate(Categorie::class, $row);
        }
        return $categories;
    }

    public function insertCategorie(Categorie $categorie): void
    {
        $sql = "INSERT INTO categories (nom) VALUES (:nom)";
        $query = $this->db->prepare($sql);
        $query->bindValue(':nom', $categorie->getNom());
        $query->execute();
        
    }

    private function hydrate(string $classe, array $ligne): object
    {
        // créer une instance de la classe reçu
        $obj = new $classe();

        foreach ($ligne as $key => $value) {
            // construire le nom du setter correspondant à la clé
            $setter = 'set' . str_replace('_', '', ucwords($key, '_'));
            // Vérifier si le setter existe dans l'objet avant de l'appeler
            if (method_exists($obj, $setter)) {
                $obj->$setter($value);
            }
        }

        return $obj;
    }
}
