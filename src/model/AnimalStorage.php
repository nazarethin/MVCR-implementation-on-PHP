<?php

require_once("Animal.php");

interface AnimalStorage {
    // Renvoie un Animal pour un identifiant donné, ou null si inexistant
    public function read(string $id): ?Animal;

    // Renvoie un tableau associatif id => Animal pour tous les animaux
    public function readAll(): array;
}
