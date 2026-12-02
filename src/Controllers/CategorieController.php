<?php

namespace App\Controllers;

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
}
