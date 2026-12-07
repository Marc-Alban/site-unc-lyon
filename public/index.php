<?php
declare (strict_types = 1);
session_start();

use Unc\Controller\FrontendController;

$page = $_GET['page'] ?? 'home';

//Récupère l'autoload
require __DIR__ . '/../vendor/autoload.php';

$pageFront = ['home'];

$controller = new FrontendController();

if (in_array($page, $pageFront)) {
    $controller->{$page . 'Action'}($_SESSION, ['get' => $_GET, 'post' => $_POST, 'files' => $_FILES]);
} else {
    // Page inconnue : affiche la page d'erreur 404
    $controller->errorAction();
}
