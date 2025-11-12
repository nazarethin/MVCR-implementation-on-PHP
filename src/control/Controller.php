<?php

require_once("view/View.php");
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");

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

    public function createNewAnimal(): void{
        $this->view->prepareAnimalCreationPage($this->router);  // Use $this->router
    }

    public function saveNewAnimal(array $data): void{
        // Extract form data and create a new Animal instance
        $name = $data['name'] ?? '';
        $species = $data['species'] ?? '';
        $age = $data['age'] ?? 0;

        $error = null;

        if(empty($name)){
            $error = "Le nom de l'animal est obligatoire.";
        }
        elseif(empty($species)){
            $error = "L'espèce de l'animal est obligatoire.";
        }elseif(!is_numeric($age) || $age <= 0){
            $error = "L'âge doit être un nombre positif.";
        }

        if ($error) {
            $this->view->prepareAnimalCreationPage($this->router, $data, $error);  // Use $this->router
            return;
        }

        // Create a new Animal instance
        $animal = new Animal($name, $species, $age);

        // Add the new animal to the storage
        $id = $this->storage->create($animal);

        // Display the newly created animal using prepareAnimalPage
        $this->view->prepareAnimalPage($animal);
    }

    function getView(): View {
        return $this->view;
    }
}

