<?php
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");

class AnimalStorageMySQL implements AnimalStorage {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function read($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM animals WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            return new Animal($row['name'], $row['species'], (int)$row['age'], $row['image']);
        }
        return null;
    }

    public function readAll() {
        $stmt = $this->pdo->query("SELECT * FROM animals");
        $animals = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $animals[$row['id']] = new Animal($row['name'], $row['species'], (int)$row['age'], $row['image']);
        }
        return $animals;
    }

    public function create(Animal $a) {
        $query = "INSERT INTO animals (name, species, age, image) VALUES (:name, :species, :age, :image)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            ':name' => $a->getName(),
            ':species' => $a->getSpecies(),
            ':age' => $a->getAge(),
            ':image' => $a->getImage()
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, Animal $a) {
        $query = "UPDATE animals SET name=:name, species=:species, age=:age, image=:image WHERE id=:id";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([
            ':name' => $a->getName(),
            ':species' => $a->getSpecies(),
            ':age' => $a->getAge(),
            ':image' => $a->getImage(),
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM animals WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }
}