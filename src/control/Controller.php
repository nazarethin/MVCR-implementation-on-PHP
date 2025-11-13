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

    public function saveNewAnimal(array $data, Router $router): void{
        $builder = new AnimalBuilder($data);

        if (!$builder->isValid()) {
            // Renvoie le formulaire avec les erreurs
            $this->view->prepareAnimalCreationPage($router, $builder);
            return;
        }

        // Create a new Animal instance
        $animal = $builder->createAnimal();

        // Add the new animal to the storage
        $id = $this->storage->create($animal);

        // Display the newly created animal using prepareAnimalPage
        $this->view->displayAnimalCreationSuccess($id);
    }

    function getView(): View {
        return $this->view;
    }
}

