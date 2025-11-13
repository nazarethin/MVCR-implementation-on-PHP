<?php

require_once("model/Animal.php");

class AnimalBuilder {
    // Constantes pour éviter les "magic strings"
    public const NAME_REF = 'NOM';
    public const SPECIES_REF = 'ESPECE';
    public const AGE_REF = 'AGE';


    private array $data;
    private ?string $error;

    public function __construct(array $data = []) {
        $this->data = $data;
        $this->error = null;
    }

    // --- Accesseurs ---
    public function getData(): array {
        return $this->data;
    }

    public function getError(): ?string {
        return $this->error;
    }

    // --- Validation ---
    public function isValid(): bool {
        $name = trim($this->data[self::NAME_REF] ?? '');
        $species = trim($this->data[self::SPECIES_REF] ?? '');
        $age = $this->data[self::AGE_REF] ?? '';

        if ($name === '') {
            $this->error = "Le nom de l'animal est obligatoire.";
            return false;
        } elseif ($species === '') {
            $this->error = "L'espèce de l'animal est obligatoire.";
            return false;
        } elseif (!is_numeric($age) || $age <= 0) {
            $this->error = "L'âge doit être un nombre positif.";
            return false;
        }

        $this->error = null;
        return true;
    }

    // --- Construction de l'objet Animal ---
    public function createAnimal(): Animal {
        return new Animal(
            htmlspecialchars($this->data[self::NAME_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8'),
            htmlspecialchars($this->data[self::SPECIES_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8'),
            (int) $this->data[self::AGE_REF]
        );
    }
}
