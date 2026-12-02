<?php

namespace App\Controllers;

use App\Models\Contact;
use App\Models\ContactRepository;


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

        $this->render(
            'contacts/liste',
            [
                'contacts' => $contacts
            ]
        );
    }

    // TODO : affiche le formulaire (GET), enregistre le contact (POST)
    public function create()
    {
        $contact = new Contact();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->recup($contact);
            $errors = $this->validate($contact);


            if(empty($errors)) {
                $this->contactRepository->insert($contact);
                $this->redirect('index.php');
            }
        }

        $this->render(
            'contacts/form',
            [
                'contact' => $contact,
                'errors' => $errors
            ]
        );
    }

    // TODO : affiche le formulaire pré-rempli (GET), modifie le contact (POST)
    public function edit() {
        //2 ==> vérifier si l'id est présent dans l'URL
        // 3 ==> récupérer le contact par son id en passant le findById du repository

        // si le existe alors appeler récup et validate pour récupérer les données et les valider puis mettre à jour le contact avec update du repository et rediriger vers la page d'accueil
    }

    // TODO : supprime un contact
    public function delete() {}

    private function render(string $view, array $donnees = []): void
    {
        $fichier =  __DIR__ . '/../Views/' . $view . '.php';

        if (file_exists($fichier)) {

            extract($donnees);
            ob_start();
            require_once $fichier;
            $content = ob_get_clean();
            require_once __DIR__ . '/../Views/layout.php';
        } else {
            throw new \Exception("Le fichier de vue '$fichier' n'existe pas.");
        }
    }

    private function recup(Contact $contact): void
    {
        $contact->setNom($_POST['nom'] ?? '');
        $contact->setPrenom($_POST['prenom'] ?? '');
        $contact->setEmail($_POST['email'] ?? '');
        $contact->setTelephone($_POST['telephone'] ?? '');
    }

    private function validate(Contact $contact)
    {
        $errors = [];

        // Valider le nom

        if(empty($contact->getNom())) {
            $errors[] = "Le nom est obligatoire.";
        }

        if(empty($contact->getEmail())){
            $errors[] = "L'email est obligatoire.";
        }elseif(!filter_var($contact->getEmail(), FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        }

        return $errors;


    }

    private function redirect(string $url): never
    {
        header("Location: " . $url);
        exit;
    }


    ///// Créer une méthode pour afficher les catégories

    public function showCategories()
    {
        $categories = $this->contactRepository->showCategories();

        $this->render(
            'categories/liste',
            [
                'categories' => $categories
            ]
        );
    }
}
