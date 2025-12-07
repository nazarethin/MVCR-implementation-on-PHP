<?php

require_once("view/View.php");
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");
require_once("model/AnimalBuilder.php");

class Controller {
    private View $view;
    private AnimalStorage $storage;
    private Router $router;  // Add Router as a property

    public function __construct(View $view, AnimalStorage $storage, Router $router) {
        $this->view = $view;
        $this->storage = $storage;
        $this->router = $router;  // Store the Router instance
    }

    public function showInformation(string $id): void {
        $animal = $this->storage->read($id);
        if ($animal) {
            $this->view->prepareAnimalPage($animal);
        } else {
            $this->view->prepareUnknownAnimalPage($id);
        }
    }

    public function showList(): void {
        $animals = $this->storage->readAll();
        $this->view->prepareListPage($animals, $this->router);  // Use $this->router
    }

    public function createNewAnimal(Router $router): void{
        $builder = new AnimalBuilder();
        $this->view->prepareAnimalCreationPage($router, $builder);  // Use $this->router
    }

    public function saveNewAnimal(array $data, Router $router): void {
        $builder = new AnimalBuilder($data);

        if (!$builder->isValid()) {

            $this->view->prepareAnimalCreationPage($router, $builder);
            return;
        }

        // 1. On récupère l'image s'il y en a une
        $imageFilename = $this->uploadImage();

        // 2. On crée l'animal (ATTENTION : Il faut modifier AnimalBuilder pour accepter l'image, 
        // ou plus simple : on l'injecte manuellement ici si on ne veut pas tout casser).
        
        // Petite astuce pour éviter de casser AnimalBuilder maintenant :
        // On construit l'animal "normalement", puis on le recrée avec l'image.
        $tempAnimal = $builder->createAnimal();
        $finalAnimal = new Animal(
            $tempAnimal->getName(), 
            $tempAnimal->getSpecies(), 
            $tempAnimal->getAge(), 
            $imageFilename // On passe l'image ici
        );

        $id = $this->storage->create($finalAnimal);
        $this->view->displayAnimalCreationSuccess($id);
    }

    function getView(): View {
        return $this->view;
    }


    private function uploadImage(): ?string {
        // Vérifie si un fichier a été envoyé sans erreur
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            
            $allowed = [
                "jpg" => "image/jpeg",
                "jpeg" => "image/jpeg",
                "png" => "image/png",
                "gif" => "image/gif"
            ];
            
            $filename = $_FILES['image']['name'];
            $filetype = $_FILES['image']['type'];
            $filesize = $_FILES['image']['size'];

            // Vérification de l'extension
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (!array_key_exists($ext, $allowed)) die("Erreur : format de fichier incorrect.");

            // Vérification de la taille (max 5Mo)
            if ($filesize > 5 * 1024 * 1024) die("Erreur : La taille du fichier est supérieure à la limite autorisée.");

            // Vérification du type MIME
            if (in_array($filetype, $allowed)) {
                // Création d'un nom unique pour éviter d'écraser une autre image
                $newFilename = uniqid() . "." . $ext;
                // Déplacement du fichier vers le dossier upload/
                // Note : le dossier 'upload' doit exister à la racine !
                // NOUVEAU CODE (Chemin absolu)
                // dirname(__DIR__, 2) remonte de 2 dossiers (sort de 'control', sort de 'src') pour revenir à la racine
                $destination = dirname(__DIR__, 2) . "/upload/" . $newFilename;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    return $newFilename;
                }
            }
        }
        return null;
    }
    
}

