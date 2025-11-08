<?php

require_once("view/View.php");
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");

class Controller {
    private View $view;
    private AnimalStorage $storage;

    public function __construct(View $view, AnimalStorage $storage) {
        $this->view = $view;
        $this->storage = $storage;
    }

    public function showInformation(string $id): void {
        $animal = $this->storage->read($id);
        if ($animal) {
            $this->view->prepareAnimalPage($animal);
        } else {
            $this->view->prepareUnknownAnimalPage($id);
        }
    }

    public function showList(Router $router): void {
        $animals = $this->storage->readAll();
        $this->view->prepareListPage($animals, $router);
    }

    public function createNewAnimal(Router $router): void{
        $this->view->prepareAnimalCreationPage($router);
    }

    public function saveNewAnimal(array $data): void{
        // Extract form data and create a new Animal instance
        $name = $data['name'] ?? '';
        $species = $data['species'] ?? '';
        $age = $data['age'] ?? 0;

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
