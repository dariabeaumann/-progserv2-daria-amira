<?php

/**
 * Va chercher les questions du quiz (avec leurs réponses) dans la base de données.
 * Toutes les requêtes sont préparées (protection contre l'injection SQL).
 */
class QuestionRepository implements RepositoryInterface {
    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Retourne toutes les questions dans l'ordre du quiz (tableau d'objets Question).
     */
    public function findAll(): array {
        $stmt = $this->pdo->prepare(
            "SELECT id_question, texte_fr, texte_en, ordre
             FROM question
             ORDER BY ordre"
        );
        $stmt->execute();
        $lignesQuestions = $stmt->fetchAll();

        // On récupère toutes les réponses d'un coup, puis on les range par question
        $stmt = $this->pdo->prepare(
            "SELECT id_reponse, texte_fr, texte_en, id_question
             FROM reponse
             ORDER BY id_reponse"
        );
        $stmt->execute();

        $reponsesParQuestion = [];
        foreach ($stmt->fetchAll() as $row) {
            $reponsesParQuestion[(int) $row['id_question']][] = $this->creerReponse($row);
        }

        $questions = [];
        foreach ($lignesQuestions as $row) {
            $id = (int) $row['id_question'];
            $questions[] = new Question(
                $id,
                $row['texte_fr'],
                $row['texte_en'],
                (int) $row['ordre'],
                $reponsesParQuestion[$id] ?? []
            );
        }

        return $questions;
    }

    /**
     * Retourne une question selon son id, ou null si elle n'existe pas.
     */
    public function findById(int $id): ?Question {
        $stmt = $this->pdo->prepare(
            "SELECT id_question, texte_fr, texte_en, ordre
             FROM question
             WHERE id_question = :id"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $stmt = $this->pdo->prepare(
            "SELECT id_reponse, texte_fr, texte_en, id_question
             FROM reponse
             WHERE id_question = :id
             ORDER BY id_reponse"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $reponses = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $reponses[] = $this->creerReponse($ligne);
        }

        return new Question($id, $row['texte_fr'], $row['texte_en'], (int) $row['ordre'], $reponses);
    }

    // Méthode privée : transforme une ligne de la base en objet Reponse
    private function creerReponse(array $row): Reponse {
        return new Reponse(
            (int) $row['id_reponse'],
            $row['texte_fr'],
            $row['texte_en'],
            (int) $row['id_question']
        );
    }
}
