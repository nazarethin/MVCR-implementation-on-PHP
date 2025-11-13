<?php

require_once("view/View.php");
require_once("control/Controller.php");

class Router {
    public function getAnimalURL(string $id): string {
            return "site.php?id=" . urlencode($id);
        }

    public function getAnimalCreationURL(): string {
        return "site.php?action=nouveau";
    }

    public function getAnimalSaveURL(): string {
        return "site.php?action=sauverNouveau";
    }

    public function POSTredirect(string $url, string $feedback): void {
        // Pour l’instant, on ignore $feedback(déjà non)
        $_SESSION['feedback'] = $feedback;
        header("Location: " . $url, true, 303);
        exit();
    }


    public function main(AnimalStorage $storage) {

        // Récupérer le feedback stocké (s’il existe)
        $feedback = $_SESSION['feedback'] ?? null;
        unset($_SESSION['feedback']); // on l’efface après lecture

        $view = new View($feedback);
            $view->menu = array(
                "site.php" => "Accueil",
                "site.php?action=liste" => "Liste des animaux",
                "site.php?action=nouveau" => "Créer un animal"
            );

        $controller = new Controller($view, $storage, $this);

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
            $controller->showList();
        } elseif ($id !== null) {
            $controller->showInformation($id);
        } elseif ($action === 'nouveau') {
            $controller->createNewAnimal($this);
        } elseif ($action === 'sauverNouveau' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->saveNewAnimal($_POST, $this);
        } else {
            $view->prepareTestPage(); // page d'accueil par défaut
        }

        //$controller->showInformation("denver");

        $view->render();
    }
}
