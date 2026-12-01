<?php

/**
 * Point d'entrée de l'application (fourni, ne pas modifier)
 */

// Chargement automatique des classes (Composer)
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ContactController;

$controller = new ContactController();

$action = $_GET['action'] ?? 'index';


match ($action) {
    'index' => $controller->index(),
    'create' => $controller->create(),
    'edit' => $controller->edit(),
    'delete' => $controller->delete(),
    default => $controller->index()
};
