<?php

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\CategorieRepository;


class CategorieController
{
    private $categorieRepository;

    public function __construct()
    {
        $this->categorieRepository = new CategorieRepository();
    }

    ///// Créer une méthode pour afficher les catégories

    public function showCategories()
    {
        $categories = $this->categorieRepository->showCategories();

        $this->render(
            'categories/liste',
            [
                'categories' => $categories
            ]
        );
    }

    public function createCategorie()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categories = new Categorie();
            $categories->setNom($_POST['nom']);
            $this->categorieRepository->insertCategorie($categories);
            $this->redirect('?action=categories');
        }


        $this->render('categories/form',[
            'pageTitle' => 'Créer une catégorie'
        ]);
    }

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

    private function redirect(string $url): never
    {
        header("Location: " . $url);
        exit;
    }
}
