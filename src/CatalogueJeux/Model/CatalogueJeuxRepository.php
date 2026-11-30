<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/CatalogueJeux.php';

class CatalogueJeuxRepository extends BDD{

    private const TRIS = [
        'nom'        => 'j.nom_jeux COLLATE NOCASE ASC',
        'popularite' => 'popularite DESC, note_moyenne DESC, j.nom_jeux ASC',
        'vues'       => 'j.nb_vues DESC, j.nom_jeux ASC',
    ];

    public function __construct(){
        parent::__construct();
    }

    public static function triValide(string $tri): string{
        return array_key_exists($tri, self::TRIS) ? $tri : 'nom';
    }

    public function lister(string $tri = 'nom'): array{
        $stmt = self::$pdo->query($this->sqlBase('', $tri));
        return $this->hydrater($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function rechercher(string $q, string $tri = 'nom'): array{
        $motif = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';

        $where = "WHERE j.nom_jeux LIKE :q1 ESCAPE '\\'
                  OR j.id_jeux IN (
                      SELECT d2.id_jeux
                      FROM Detient d2
                      JOIN Genre g2 ON g2.id_genre = d2.id_genre
                      WHERE g2.Genre LIKE :q2 ESCAPE '\\'
                  )";

        $stmt = self::$pdo->prepare($this->sqlBase($where, $tri));
        $stmt->execute([':q1' => $motif, ':q2' => $motif]);
        return $this->hydrater($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function incrementerVues(int $idJeux): void{
        $stmt = self::$pdo->prepare('UPDATE Jeux SET nb_vues = nb_vues + 1 WHERE id_jeux = :id');
        $stmt->execute([':id' => $idJeux]);
    }

    private function sqlBase(string $where, string $tri): string{
        $ordre = self::TRIS[self::triValide($tri)];

        return 'SELECT j.id_jeux, j.nom_jeux, j.description_jeux, j.logo, j.nb_vues,
                       GROUP_CONCAT(g.Genre, \', \') AS genres,
                       (SELECT COUNT(*) FROM "Enregistrer_Bibliothèque_" b
                         WHERE b.id_jeux = j.id_jeux) AS popularite,
                       (SELECT COALESCE(AVG(a.note), 0) FROM Donne_avis a
                         WHERE a.id_jeux = j.id_jeux) AS note_moyenne
                FROM Jeux j
                LEFT JOIN Detient d ON d.id_jeux = j.id_jeux
                LEFT JOIN Genre g ON g.id_genre = d.id_genre
                ' . $where . '
                GROUP BY j.id_jeux
                ORDER BY ' . $ordre;
    }

    private function hydrater(array $lignes): array{
        $jeux = [];
        foreach ($lignes as $l) {
            $jeux[] = new CatalogueJeux(
                (int) $l['id_jeux'],
                (string) $l['nom_jeux'],
                $l['description_jeux'],
                (string) $l['logo'],
                $l['genres'],
                (int) $l['popularite'],
                (int) $l['nb_vues'],
            );
        }
        return $jeux;
    }
}
