<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/CatalogueJeux.php';

class CatalogueJeuxRepository extends BDD{

    private const TRIS = [
        'nom'        => 'j.nom_jeux COLLATE NOCASE ASC',
        'popularite' => 'note_moyenne DESC, nb_avis DESC, j.nom_jeux COLLATE NOCASE ASC',
        'vues'       => 'visiteurs DESC, j.nom_jeux COLLATE NOCASE ASC',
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

    private function sqlBase(string $where, string $tri): string{
        $ordre = self::TRIS[self::triValide($tri)];

        return 'SELECT j.id_jeux, j.nom_jeux, j.description_jeux, j.logo,
                       GROUP_CONCAT(g.Genre, \', \') AS genres,
                       (SELECT AVG(a.note) FROM Donne_avis a
                         WHERE a.id_jeux = j.id_jeux) AS note_moyenne,
                       (SELECT COUNT(*) FROM Donne_avis a2
                         WHERE a2.id_jeux = j.id_jeux) AS nb_avis,
                       (SELECT COUNT(*) FROM Visite v
                         WHERE v.id_jeux = j.id_jeux) AS visiteurs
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
                $l['note_moyenne'] === null ? null : round((float) $l['note_moyenne'], 1),
                (int) $l['nb_avis'],
                (int) $l['visiteurs']
            );
        }
        return $jeux;
    }
}
