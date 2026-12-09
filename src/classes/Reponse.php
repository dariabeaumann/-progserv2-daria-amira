<?php

/**
 * Représente une réponse proposée pour une question (une ligne de la table `reponse`).
 */
class Reponse {
    public const LANGUE_PAR_DEFAUT = 'fr';

    private int $id;
    private string $texteFr;
    private string $texteEn;
    private int $idQuestion;

    public function __construct(int $id, string $texteFr, string $texteEn, int $idQuestion) {
        $this->id = $id;
        $this->texteFr = $texteFr;
        $this->texteEn = $texteEn;
        $this->idQuestion = $idQuestion;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getTexte(string $langue = self::LANGUE_PAR_DEFAUT): string {
        return $langue === 'en' ? $this->texteEn : $this->texteFr;
    }

    public function getIdQuestion(): int {
        return $this->idQuestion;
    }
}
