<?php

/**
 * Enregistre et retrouve les résultats de quiz dans la base de données.
 * Toutes les requêtes sont préparées (protection contre l'injection SQL).
 */
class TentativeRepository implements RepositoryInterface {
    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Retourne toutes les tentatives, la plus récente d'abord.
     */
    public function findAll(): array {
        $stmt = $this->pdo->prepare(
            "SELECT id_tentative, date_heure, id_utilisateur, id_kitty
             FROM tentative
             ORDER BY date_heure DESC, id_tentative DESC"
        );
        $stmt->execute();

        return $this->creerTentatives($stmt->fetchAll());
    }

    /**
     * Retourne une tentative selon son id, ou null si elle n'existe pas.
     */
    public function findById(int $id): ?Tentative {
        $stmt = $this->pdo->prepare(
            "SELECT id_tentative, date_heure, id_utilisateur, id_kitty
             FROM tentative
             WHERE id_tentative = :id"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        return $row ? $this->creerTentative($row) : null;
    }

    /**
     * Retourne les tentatives d'un utilisateur, la plus récente d'abord.
     */
    public function findByUtilisateur(int $idUtilisateur): array {
        $stmt = $this->pdo->prepare(
            "SELECT id_tentative, date_heure, id_utilisateur, id_kitty
             FROM tentative
             WHERE id_utilisateur = :id
             ORDER BY date_heure DESC, id_tentative DESC"
        );
        $stmt->bindValue(':id', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();

        return $this->creerTentatives($stmt->fetchAll());
    }

    /**
     * Enregistre un quiz terminé : 1 ligne dans `tentative`
     * et 1 ligne par trait dans `resultat_trait`. Retourne l'id de la tentative.
     */
    public function save(int $idUtilisateur, int $idKitty, array $pourcentages): int {
        // Transaction : soit tout est enregistré, soit rien
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO tentative (id_utilisateur, id_kitty) VALUES (:utilisateur, :kitty)"
            );
            $stmt->bindValue(':utilisateur', $idUtilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':kitty', $idKitty, PDO::PARAM_INT);
            $stmt->execute();

            $idTentative = (int) $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare(
                "INSERT INTO resultat_trait (id_tentative, id_trait, pourcentage)
                 VALUES (:tentative, :trait, :pourcentage)"
            );
            foreach ($pourcentages as $idTrait => $pourcentage) {
                $stmt->bindValue(':tentative', $idTentative, PDO::PARAM_INT);
                $stmt->bindValue(':trait', (int) $idTrait, PDO::PARAM_INT);
                $stmt->bindValue(':pourcentage', (int) $pourcentage, PDO::PARAM_INT);
                $stmt->execute();
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }

        return $idTentative;
    }

    // Transforme plusieurs lignes de la base en objets Tentative
    private function creerTentatives(array $lignes): array {
        $tentatives = [];
        foreach ($lignes as $row) {
            $tentatives[] = $this->creerTentative($row);
        }
        return $tentatives;
    }

    // Transforme une ligne de la base en objet Tentative (avec ses pourcentages)
    private function creerTentative(array $row): Tentative {
        $stmt = $this->pdo->prepare(
            "SELECT id_trait, pourcentage FROM resultat_trait WHERE id_tentative = :id"
        );
        $stmt->bindValue(':id', (int) $row['id_tentative'], PDO::PARAM_INT);
        $stmt->execute();

        $pourcentages = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $pourcentages[(int) $ligne['id_trait']] = (int) $ligne['pourcentage'];
        }

        return new Tentative(
            (int) $row['id_tentative'],
            $row['date_heure'],
            (int) $row['id_utilisateur'],
            (int) $row['id_kitty'],
            $pourcentages
        );
    }
}
