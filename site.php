<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");

/* Inclusion des classes utilisées dans ce fichier */
require_once("Router.php");
require_once("src/model/Animal.php");
require_once("src/model/AnimalStorageStub.php");
require_once("model/AnimalStorageSession.php");

session_start(); // start session before creating storage

/*
 * Cette page est simplement le point d'arrivée de l'internaute
 * sur notre site. On se contente de créer un routeur
 * et de lancer son main.
 */
$router = new Router();
$storage = new AnimalStorageSession(); 
$router->main($storage);
//Pour acceder a la page de Liste des animaux: https://dev-ulan211.users.info.unicaen.fr/TP7/exoMVCR/site.php?action=liste
?>