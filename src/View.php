<?php

require_once("view/View.php");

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
        $this->content .= "<p><a href='site.php?action=liste'>Voir la liste des animaux</a></p>";
    }

    public function prepareAnimalPage($name, $species): void {
        $this->title = "Page sur $name";
        $this->content = "<p>$name est un animal de l'espèce $species.</p>";
    }
}
