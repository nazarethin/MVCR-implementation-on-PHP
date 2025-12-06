<?php

require_once('model/AnimalStorage.php');
require_once('model/Animal.php');

class AnimalStorageMySQL implements AnimalStorage {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function read($id) {
        // Protection contre injection SQL : Utilisation de :id
        $stmt = $this->pdo->prepare("SELECT * FROM animals WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new Animal($data['name'], $data['species'], (int)$data['age']);
        }

        return null;
    }

    public function readAll() {
        $stmt = $this->pdo->query("SELECT * FROM animals");
        $animals = [];
        
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // CORRECTION CRITIQUE ICI :
            // On utilise l'ID de la base de données ($data['id']) comme clé du tableau
            // au lieu de laisser PHP mettre 0, 1, 2...
            $animals[$data['id']] = new Animal($data['name'], $data['species'], (int)$data['age']);
        }

        return $animals;
    }

    public function create(Animal $a) {
        // Requête préparée (INSERT)
        $query = "INSERT INTO animals (name, species, age) VALUES (:name, :species, :age)";
        $stmt = $this->pdo->prepare($query);
        
        $stmt->execute([
            ':name' => $a->getName(),
            ':species' => $a->getSpecies(),
            ':age' => $a->getAge()
        ]);

        // Retourne l'ID créé par la base de données
        return $this->pdo->lastInsertId();
    }

    public function update($id, Animal $a) {
        // Requête préparée (UPDATE)
        $query = "UPDATE animals SET name=:name, species=:species, age=:age WHERE id=:id";
        $stmt = $this->pdo->prepare($query);
        
        // bindValue est utile si on veut forcer le type, mais execute(array) suffit souvent
        $success = $stmt->execute([
            ':name' => $a->getName(),
            ':species' => $a->getSpecies(),
            ':age' => $a->getAge(),
            ':id' => $id
        ]);
        
        return $success;
    }

    public function delete($id) {
        // Requête préparée (DELETE)
        $query = "DELETE FROM animals WHERE id=:id";
        $stmt = $this->pdo->prepare($query);
        
        return $stmt->execute([':id' => $id]);
    }
}