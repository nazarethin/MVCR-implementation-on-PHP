<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");

/* Inclusion des classes utilisées dans ce fichier */
require_once("Router.php");
require_once("src/model/Animal.php");
require_once("src/model/AnimalStorageMySQL.php");  // Remplacer AnimalStorageStub par AnimalStorageMySQL
require_once("model/AnimalStorageSession.php");
require_once('/users/ulan211/private/mysql_config.php');  // Inclure le fichier mysql_config.php pour les paramètres de la DB

session_start(); // démarrer la session avant de créer le stockage

/*
 * Connexion à la base de données MySQL avec PDO
 */
try {
    $pdo = new PDO(
        'mysql:host=' . MYSQL_HOST . ';dbname=' . MYSQL_DB . ';port=' . MYSQL_PORT,
        MYSQL_USER, MYSQL_PASSWORD
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

/*
 * Création de l'instance de AnimalStorageMySQL
 * On passe l'instance PDO à AnimalStorageMySQL
 */
$storage = new AnimalStorageMySQL($pdo);

/*
 * Création du routeur
 */
$router = new Router();
$router->main($storage); // Lancer l'application avec le stockage MySQL

// Pour accéder à la page de Liste des animaux, utilisez :
// https://dev-ulan211.users.info.unicaen.fr/TP7/exoMVCR/site.php?action=liste
?>
