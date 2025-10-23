<?php

require_once("view/View.php");
require_once("model/Animal.php");

class Controller {
    private View $view;
    private $animalsTab;

    function __construct(View $view) {
        $this->view = $view;
        $this->animalsTab = array(
	        'medor' => new Animal('Médor', 'chien', 5),
	        'felix' => new Animal('Félix', 'chat', 3),
	        'denver' => new Animal('Denver', 'dinosaure', 1000000),
        );
    }

    public function showInformation($id): void {
	    //$this->view->prepareAnimalPage("Médor", "chien");
        if(array_key_exists($id, $this->animalsTab)) {
            $animal = $this->animalsTab[$id];
            $this->view->prepareAnimalPage($animal);
        } else {
            $this->view->prepareUnknownAnimalPage($id);
        }
    }

    public function showList(Router $router): void {
        $this->view->prepareListPage($this->animalsTab, $router);
    }


    function get_name() {
        return $this->view;
    }
}