<?php

require_once("view/View.php");

class Controller {
    private View $view;
    private $animalsTab;

    function __construct(View $view) {
        $this->view = $view;
        $this->animalsTab = array(
	        'medor' => array('Médor', 'chien'),
	        'felix' => array('Félix', 'chat'),
	        'denver' => array('Denver', 'dinosaure'),
        );
    }

    public function showInformation($id) {
	    $this->view->prepareAnimalPage("Médor", "chien");
        if(array_key_exists($id, $this->animalsTab)) {
            [$name, $species] = $this->animalsTab[$id];
            $this->view->prepareAnimalPage($name, $species);
        } else {
            $this->view->prepareUnknownAnimalPage($id);
        }
    }

    function get_name() {
        return $this->view;
    }
}