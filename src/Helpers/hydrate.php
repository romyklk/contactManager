<?php
namespace App\Helpers;

// TODO : transforme une ligne de la base (tableau) en objet de la classe donnée
function hydrate(string $classe, array $ligne): object
{
    // créer une instance de la classe reçu
    $obj = new $classe();

    foreach ($ligne as $key => $value) {
        // construire le nom du setter correspondant à la clé
        $setter = 'set'. str_replace('_','',ucwords($key,'_'));

        // Vérifier si le setter existe dans l'objet avant de l'appeler
        if (method_exists($obj, $setter)) {
            $obj->$setter($value);
        }

    }

    return $obj;
}
