<?php

require_once("model/Animal.php");

class View {
    public string $title;
    public string $content;

    // Méthode qui affiche une page HTML complète
    public function render(): void {
        echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>{$this->title}</title>
</head>
<body>
    <h1>{$this->title}</h1>
    <div>{$this->content}</div>
</body>
</html>";
    }

    
    public function prepareTestPage(): void {
        $this->title = "Page de test";
        $this->content = "<p>Ceci est une page de test.</p>";
    }

    public function prepareAnimalPage(Animal $animal): void {
        $this->title = "Page sur " . htmlspecialchars($animal->getName());
        $this->content = "<p>" . htmlspecialchars($animal->getName()) .
                         " est un animal de l'espèce " . htmlspecialchars($animal->getSpecies()) .
                         " et il a " . htmlspecialchars($animal->getAge()) . " ans.</p>";
    }

    public function prepareUnknownAnimalPage(string $id): void {
        $this->title = "Erreur : animal inconnu";
        $this->content = "<p>Aucun animal trouvé pour l’identifiant : " . htmlspecialchars($id) . "</p>";
}
}
