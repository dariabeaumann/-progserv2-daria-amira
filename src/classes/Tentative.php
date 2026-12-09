<?php

/**
 * Représente un quiz terminé par un utilisateur (une ligne de la table `tentative`),
 * avec ses pourcentages par trait.
 */
class Tentative {
    private int $id;
    private string $dateHeure;
    private int $idUtilisateur;
    private int $idKitty;
    // Tableau : id du trait => pourcentage
    private array $pourcentages;

    public function __construct(int $id, string $dateHeure, int $idUtilisateur, int $idKitty, array $pourcentages = []) {
        $this->id = $id;
        $this->dateHeure = $dateHeure;
        $this->idUtilisateur = $idUtilisateur;
        $this->idKitty = $idKitty;
        $this->pourcentages = $pourcentages;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getDateHeure(): string {
        return $this->dateHeure;
    }

    public function getIdUtilisateur(): int {
        return $this->idUtilisateur;
    }

    public function getIdKitty(): int {
        return $this->idKitty;
    }

    public function getPourcentages(): array {
        return $this->pourcentages;
    }
}
