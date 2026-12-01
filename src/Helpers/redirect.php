<?php
namespace App\Helpers;

// TODO : redirige vers l'url puis arrête le script
function redirect(string $url): never
{
    header("Location: " . $url);
    exit;
}
