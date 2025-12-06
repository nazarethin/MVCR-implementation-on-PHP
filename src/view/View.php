<?php

require_once("model/Animal.php");

class View {
    public string $title;
    public string $content;
    public ?string $feedback;
    
    public function __construct(?string $feedback = null) {
        $this->feedback = $feedback;
    }

    // Méthode qui affiche une page HTML complète
    public function render(): void {
    echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>" . htmlspecialchars($this->title) . "</title>
</head>
<body>";

    // Feedback message (if any)
    if (!empty($this->feedback)) {
        echo "<div style='background-color: #dff0d8; padding: 10px; border-radius: 5px;'>
                " . htmlspecialchars($this->feedback) . "
                </div>";
    }

    // Display menu
    if (!empty($this->menu)) {
        echo "<nav><ul>";
        foreach ($this->menu as $url => $text) {
            echo "<li><a href='" . htmlspecialchars($url) . "'>" . htmlspecialchars($text) . "</a></li>";
        }
        echo "</ul></nav>";
    }

    // Display page content
    echo "<h1>" . htmlspecialchars($this->title) . "</h1>
          <div>" . $this->content . "</div>
</body>
</html>";
}


    
    public function prepareTestPage(): void {
        $this->title = "Page de test";
        $this->content = "<p>Ceci est une page de test.</p>";
    }

    public function prepareAnimalPage(Animal $animal): void {
        $this->title = "Page sur " . htmlspecialchars($animal->getName());
        
        $this->content = "";
        
        // Affichage de l'image si elle existe
        if ($animal->getImage()) {
            // On suppose que les images sont dans le dossier 'upload'
            $imagePath = "upload/" . htmlspecialchars($animal->getImage());
            $this->content .= "<img src='$imagePath' alt='Image de l animal' style='max-width:300px; display:block; margin-bottom:20px;'>";
        }

        $this->content .= "<p>" . htmlspecialchars($animal->getName()) .
                        " est un animal de l'espèce " . htmlspecialchars($animal->getSpecies()) .
                        " et il a " . $animal->getAge() . " ans.</p>";
    }


    public function prepareListPage(array $animals, Router $router): void {
        $this->title = "Liste des animaux";
        $this->content = "<ul>";

        foreach ($animals as $id => $animal) {
            // Chaque nom devient un lien vers la page de l'animal
            $url = $router->getAnimalURL($id);
            $this->content .= "<li><a href='" . htmlspecialchars($url) . "'>" 
                          . htmlspecialchars($animal->getName()) . "</a></li>";
        }

        $this->content .= "</ul>";
    }


    public function prepareUnknownAnimalPage(string $id): void {
        $this->title = "Erreur : animal inconnu";
        $this->content = "<p>Aucun animal trouvé pour l’identifiant : " . htmlspecialchars($id) . "</p>";
    }

    public function prepareDebugPage($variable): void {
        $this->title = 'Debug';
        $this->content = '<pre>' . htmlspecialchars(var_export($variable, true)) . '</pre>';
    }

    public function prepareAnimalCreationPage(Router $router, AnimalBuilder $builder): void {
        $data = $builder->getData();
        $error = $builder->getError();

        $name = htmlspecialchars($data[AnimalBuilder::NAME_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $species = htmlspecialchars($data[AnimalBuilder::SPECIES_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $age = htmlspecialchars($data[AnimalBuilder::AGE_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');

        $this->title = "Créer un nouvel animal";

        $this->content = "<h2>Créer un animal</h2>";
        if ($error) {
            $this->content .= "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
        }

        $this->content .= "<form action='" . htmlspecialchars($router->getAnimalSaveURL()) . "' method='POST' enctype='multipart/form-data'>
            <label>Nom : <input type='text' name='" . AnimalBuilder::NAME_REF . "' value='$name'></label><br>
            <label>Espèce : <input type='text' name='" . AnimalBuilder::SPECIES_REF . "' value='$species'></label><br>
            <label>Âge : <input type='number' name='" . AnimalBuilder::AGE_REF . "' value='$age'></label><br>
            <label>Image : <input type='file' name='image'></label><br>
            <input type='submit' value='Créer'>
        </form>";
    }
    
    public function displayAnimalCreationSuccess(string $id): void {
        global $router;
        $router->POSTredirect($router->getAnimalURL($id), "Animal ajouté avec succès !");
    }




}
