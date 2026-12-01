<?php

namespace App\Models;

use App\Models\Contact;
use function App\Helpers\hydrate;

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
            $contacts[] = hydrate(Contact::class, $row);
        }
        return $contacts;
    }

    // TODO : retourne un contact, ou false s'il n'existe pas
    public function findById(int $id): Contact|false {}

    // TODO : ajoute un contact et retourne son id
    public function insert(Contact $contact): int {}

    // TODO : modifie un contact
    public function update(Contact $contact): bool {}

    // TODO : supprime un contact
    public function delete(int $id): bool {}
}
