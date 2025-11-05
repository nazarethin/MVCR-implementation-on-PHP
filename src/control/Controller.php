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

    function getView(): View {
        return $this->view;
    }
}
