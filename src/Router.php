<?php

require_once("view/View.php");
require_once("control/Controller.php");

class Router {
    public function main() {

        $view = new View();
        $controller = new Controller($view);

        //echo "Hello world";

        //$view->prepareTestPage();

        //$view->prepareAnimalPage("Médor", "chien");
        
        // Récupérer le paramètre id de l'URL
        $id = $_GET['id'] ?? null;

        if ($id) {
            // S'il y a un id, afficher l'animal correspondant
            $controller->showInformation($id);
        } else {
            // Sinon, afficher la page d'accueil
            $view->prepareTestPage();
        }

        $controller->showInformation("denver");

        $view->render();
    }
}
