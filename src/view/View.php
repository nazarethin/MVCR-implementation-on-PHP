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

    // Afficher menu
    if (!empty($this->menu)) {
        echo "<nav><ul>";
        foreach ($this->menu as $url => $text) {
            echo "<li><a href='" . htmlspecialchars($url) . "'>" . htmlspecialchars($text) . "</a></li>";
        }
        echo "</ul></nav>";
    }

    // Afficher la page de contenu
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

        // Note : enctype pour upload
        $this->content .= "<form action='" . htmlspecialchars($router->getAnimalSaveURL()) . "' method='POST' enctype='multipart/form-data'>
            <label>Nom : <input type='text' name='" . AnimalBuilder::NAME_REF . "' value='$name'></label><br>
            <label>Espèce : <input type='text' name='" . AnimalBuilder::SPECIES_REF . "' value='$species'></label><br>
            <label>Âge : <input type='number' name='" . AnimalBuilder::AGE_REF . "' value='$age'></label><br>
            
            <label>Image : 
                <input type='file' name='image' id='image_input' accept='image/*'>
            </label><br>
            
            <img id='image_preview' src='#' alt='Aperçu de l image' style='display:none; max-width: 200px; margin-top: 10px; border: 1px solid #ccc; padding: 5px;' />
            <br>

            <input type='submit' value='Créer'>
        </form>";

        // --- JavaScript ---
        $this->content .= "
        <script>
            // Listen for changes on the file input
            document.getElementById('image_input').onchange = function(evt) {
                const [file] = this.files;
                if (file) {
                    // Create a temporary URL for the selected file
                    const preview = document.getElementById('image_preview');
                    preview.src = URL.createObjectURL(file);
                    preview.style.display = 'block'; // Show the image
                }
            };
        </script>";
    }
    
    public function displayAnimalCreationSuccess(string $id): void {
        global $router;
        $router->POSTredirect($router->getAnimalURL($id), "Animal ajouté avec succès !");
    }




}
