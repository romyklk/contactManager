<?php

namespace App\Controllers;

use App\Models\ContactRepository;

use function App\Helpers\render;

class ContactController
{
    private $contactRepository;

    public function __construct()
    {
        $this->contactRepository = new ContactRepository();
    }

    // TODO : affiche la liste des contacts
    public function index()
    {
        $contacts = $this->contactRepository->findAll();

        render(
            'contacts/liste',
            ['contacts' => $contacts]
        );
    }

    // TODO : affiche le formulaire (GET), enregistre le contact (POST)
    public function create() {}

    // TODO : affiche le formulaire pré-rempli (GET), modifie le contact (POST)
    public function edit() {}

    // TODO : supprime un contact
    public function delete() {}
}
