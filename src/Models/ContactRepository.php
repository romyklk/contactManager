<?php

namespace App\Models;

use App\Models\Categorie;
use App\Models\Contact;
use PDO;

class ContactRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // TODO : retourne tous les contacts
    /** @return Contact[] */
    public function findAll(): array
    {
        $sql = "SELECT * FROM contacts ORDER BY nom ASC";
        $query = $this->db->prepare($sql);
        $query->execute();
        $contacts = [];

        foreach ($query->fetchAll() as $row) {
            $contacts[] = $this->hydrate(Contact::class, $row);
        }
        return $contacts;
    }

    // TODO : retourne un contact, ou false s'il n'existe pas
    public function findById(int $id): Contact|false {
        //1 récupérer le contact par son id. si le contact n'existe pas, retourner false sinon retourner le contact hydraté
    }

    // TODO : ajoute un contact et retourne son id
    public function insert(Contact $contact): int {
        $sql = "INSERT INTO contacts (nom, prenom, email, telephone)
                    VALUES (:nom, :prenom, :email, :telephone)";
        $query = $this->db->prepare($sql);
        $query->bindValue(':nom', $contact->getNom());
        $query->bindValue(':prenom', $contact->getPrenom());
        $query->bindValue(':email', $contact->getEmail());
        $query->bindValue(':telephone', $contact->getTelephone());
        $query->execute();
        return (int)$this->db->lastInsertId();
    }

    // TODO : modifie un contact
    public function update(Contact $contact): bool {
        $sql = "UPDATE contacts SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->bindValue(':nom', $contact->getNom());
        $query->bindValue(':prenom', $contact->getPrenom());
        $query->bindValue(':email', $contact->getEmail());
        $query->bindValue(':telephone', $contact->getTelephone());
        $query->bindValue(':id', $contact->getId());
        return $query->execute();
    }

    // TODO : supprime un contact
    public function delete(int $id): bool {}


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
}
