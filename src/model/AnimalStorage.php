<?php

require_once("Animal.php");

interface AnimalStorage {
    // Retourne un Animal ou null
    public function read($id);

    // Retourne un tableau id => Animal
    public function readAll();

    public function create(Animal $a);
    public function update($id, Animal $a);
    public function delete($id);
}
