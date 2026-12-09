<?php

/**
 * Calcule le résultat d'un quiz à partir des réponses choisies :
 *  - la Kitty de la personne (celle qui a le plus de points)
 *  - un pourcentage pour chaque trait (points obtenus / points possibles)
 */
class Calculateur {
    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * $idsReponses : les ids des réponses choisies (une par question).
     * Retourne ['id_kitty' => 3, 'pourcentages' => [id_trait => pourcentage, ...]]
     */
    public function calculer(array $idsReponses): array {
        // On s'assure que ce sont bien des nombres entiers
        $ids = array_map('intval', $idsReponses);

        return [
            'id_kitty' => $this->trouverKitty($ids),
            'pourcentages' => $this->calculerPourcentages($ids),
        ];
    }

    // La Kitty avec le plus de points. En cas d'égalité : la plus petite priorité de départage.
    private function trouverKitty(array $ids): int {
        // Un "?" par réponse choisie (les valeurs sont envoyées séparément : pas d'injection SQL)
        $marqueurs = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->pdo->prepare(
            "SELECT k.id_kitty, SUM(pk.points) AS total
             FROM points_kitty pk
             JOIN kitty k ON k.id_kitty = pk.id_kitty
             WHERE pk.id_reponse IN ($marqueurs)
             GROUP BY k.id_kitty, k.priorite_departage
             ORDER BY total DESC, k.priorite_departage ASC
             LIMIT 1"
        );
        $stmt->execute($ids);
        $row = $stmt->fetch();

        return (int) $row['id_kitty'];
    }

    // Pourcentage de chaque trait = points obtenus / points maximum possibles * 100
    private function calculerPourcentages(array $ids): array {
        $marqueurs = implode(',', array_fill(0, count($ids), '?'));

        // Points obtenus par la personne pour chaque trait
        $stmt = $this->pdo->prepare(
            "SELECT id_trait, SUM(points) AS total
             FROM points_trait
             WHERE id_reponse IN ($marqueurs)
             GROUP BY id_trait"
        );
        $stmt->execute($ids);

        $obtenus = [];
        foreach ($stmt->fetchAll() as $row) {
            $obtenus[(int) $row['id_trait']] = (int) $row['total'];
        }

        // Points maximum possibles : pour chaque question, le meilleur score que le trait peut avoir
        $stmt = $this->pdo->prepare(
            "SELECT t.id_trait, SUM(t.maximum) AS total
             FROM (
                 SELECT r.id_question, pt.id_trait, MAX(pt.points) AS maximum
                 FROM points_trait pt
                 JOIN reponse r ON r.id_reponse = pt.id_reponse
                 GROUP BY r.id_question, pt.id_trait
             ) t
             GROUP BY t.id_trait"
        );
        $stmt->execute();

        $pourcentages = [];
        foreach ($stmt->fetchAll() as $row) {
            $idTrait = (int) $row['id_trait'];
            $maximum = (int) $row['total'];
            $points = $obtenus[$idTrait] ?? 0;

            $pourcentages[$idTrait] = $maximum > 0 ? (int) round($points * 100 / $maximum) : 0;
        }

        return $pourcentages;
    }
}
