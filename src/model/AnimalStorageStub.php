<?php

require_once("Animal.php");
require_once("AnimalStorage.php");

class AnimalStorageStub implements AnimalStorage {
    private array $animals;

    public function __construct() {
        $this->animals = [
            'medor' => new Animal('Médor', 'chien', 5),
            'felix' => new Animal('Félix', 'chat', 3),
            'denver' => new Animal('Denver', 'dinosaure', 1000000),
        ];
    }

    public function read(string $id): ?Animal {
        return $this->animals[$id] ?? null;
    }

    public function readAll(): array {
        return $this->animals;
    }
}
