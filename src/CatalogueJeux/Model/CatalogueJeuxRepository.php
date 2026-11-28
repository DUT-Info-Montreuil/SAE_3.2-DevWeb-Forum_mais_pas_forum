<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/CatalogueJeux.php';

class CatalogueJeuxRepository extends BDD{
    public function __construct(){
        parent::__construct();
    }

    public function lister(): array{
        $stmt = self::$pdo->query($this->sqlBase(''));
        return $this->hydrater($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function rechercher(string $q): array{
        $motif = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';

        $where = "WHERE j.nom_jeux LIKE :q1 ESCAPE '\\'
                  OR j.id_jeux IN (
                      SELECT d2.id_jeux
                      FROM Detient d2
                      JOIN Genre g2 ON g2.id_genre = d2.id_genre
                      WHERE g2.Genre LIKE :q2 ESCAPE '\\'
                  )";

        $stmt = self::$pdo->prepare($this->sqlBase($where));
        $stmt->execute([':q1' => $motif, ':q2' => $motif]);
        return $this->hydrater($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    private function sqlBase(string $where): string{
        return "SELECT j.id_jeux, j.nom_jeux, j.description_jeux, j.logo,
                       GROUP_CONCAT(g.Genre, ', ') AS genres
                FROM Jeux j
                LEFT JOIN Detient d ON d.id_jeux = j.id_jeux
                LEFT JOIN Genre g ON g.id_genre = d.id_genre
                $where
                GROUP BY j.id_jeux
                ORDER BY j.nom_jeux";
    }

    private function hydrater(array $lignes): array{
        $jeux = [];
        foreach ($lignes as $l) {
            $jeux[] = new CatalogueJeux(
                (int) $l['id_jeux'],
                (string) $l['nom_jeux'],
                $l['description_jeux'],
                (string) $l['logo'],
                $l['genres']
            );
        }
        return $jeux;
    }
}
