<?php

class Animal {
    private string $name;
    private string $species;
    private int $age;
    private ?string $image; // Peut être null (pas d'image)

    public function __construct(string $name, string $species, int $age, ?string $image = null) {
        $this->name = $name;
        $this->species = $species;
        $this->age = $age;
        $this->image = $image;
    }

    public function getName(): string { return $this->name; }
    public function getSpecies(): string { return $this->species; }
    public function getAge(): int { return $this->age; }
    public function getImage(): ?string { return $this->image; }
}