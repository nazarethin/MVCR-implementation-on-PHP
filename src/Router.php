<?php

require_once("View.php");

class Router {
    public function main() {

        $view = new View();

        echo "Hello world";

        $view->prepareTestPage();

        $view->prepareAnimalPage("Médor", "chien");

        $view->render();
    }
}
