<?php

/**
 * Représente une question du quiz (une ligne de la table `question`)
 * avec ses réponses possibles.
 */
class Question {
    public const LANGUE_PAR_DEFAUT = 'fr';

    private int $id;
    private string $texteFr;
    private string $texteEn;
    private int $ordre;
    // Tableau d'objets Reponse
    private array $reponses;

    public function __construct(int $id, string $texteFr, string $texteEn, int $ordre, array $reponses = []) {
        $this->id = $id;
        $this->texteFr = $texteFr;
        $this->texteEn = $texteEn;
        $this->ordre = $ordre;
        $this->reponses = $reponses;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getTexte(string $langue = self::LANGUE_PAR_DEFAUT): string {
        return $langue === 'en' ? $this->texteEn : $this->texteFr;
    }

    public function getOrdre(): int {
        return $this->ordre;
    }

    public function getReponses(): array {
        return $this->reponses;
    }

    // Vérifie qu'une réponse fait bien partie de CETTE question
    public function aLaReponse(int $idReponse): bool {
        foreach ($this->reponses as $reponse) {
            if ($reponse->getId() === $idReponse) {
                return true;
            }
        }
        return false;
    }
}
