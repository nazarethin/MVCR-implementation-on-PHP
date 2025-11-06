<?php

require_once("view/View.php");
require_once("control/Controller.php");

class Router {
    public function getAnimalURL(string $id): string {
            return "site.php?id=" . urlencode($id);
        }
    public function main(AnimalStorage $storage) {

        $view = new View();
        $view->menu = [
            "site.php" => "Accueil",
            "site.php?action=liste" => "Liste des animaux"
        ];
        $controller = new Controller($view, $storage);

        //echo "Hello world";

        //$view->prepareTestPage();

        //$view->prepareAnimalPage("Médor", "chien");

        // Récupérer le paramètre id de l'URL
        $id = $_GET['id'] ?? null;
        $action = $_GET['action'] ?? null;

        if ($id) {
            // S'il y a un id, afficher l'animal correspondant
            $controller->showInformation($id);
        } else {
            // Sinon, afficher la page d'accueil
            $view->prepareTestPage();
        }

        $action = $_GET['action'] ?? null;

        if ($action === 'liste') {
            $controller->showList($this);
        } elseif ($id !== null) {
            $controller->showInformation($id);
        } else {
            $view->prepareTestPage(); // page d'accueil par défaut
        }

        //$controller->showInformation("denver");

        $view->render();
    }
}
