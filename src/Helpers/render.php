<?php
namespace App\Helpers;

// TODO : affiche la vue dans le layout en lui transmettant les données
function render(string $view, array $donnees = []): void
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
