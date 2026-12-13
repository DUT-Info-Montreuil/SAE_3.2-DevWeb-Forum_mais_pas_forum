<?php
//http://localhost/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/ test
require_once __DIR__ . '/../../Discussion/Model/DiscussionRepository.php';
class JeuxRepository extends BDD{
    private DiscussionRepository $discussionRepository;
    public function __construct()
    {

        parent::__construct();
        $this->discussionRepository = new DiscussionRepository();
    }
    public function findAll(): array{
        $requete = self::$pdo->prepare("SELECT * FROM Jeux");
        $requete->execute();
        $resultats = $requete->fetchAll(PDO::FETCH_ASSOC);

        $listedejeux = [];

        foreach($resultats as $r){
            $listedejeux[] = Jeux::fromArray($r);
        }
    return $listedejeux;}

    public function findById(int $id_jeux): ?Jeux{
        $requete = self::$pdo->prepare("SELECT * FROM Jeux WHERE id_jeux = :id_jeux");
        $requete->execute(["id_jeux" => $id_jeux]);
        $resultat = $requete->fetch(PDO::FETCH_ASSOC);
        if (!$resultat){
            return null;
        }
        return Jeux::fromArray($resultat);
    }

    public function ajouter(Jeux $j): int{ //je meteais arreter la et je devais maide du TP4 pour le finir !
        $requete = self::$pdo->prepare("INSERT INTO Jeux (nom_jeux, configuration_minimal, configuration_requise, description_jeux , logo) VALUES (:nom_jeux, :configuration_minimal, :configuration_requise, :description_jeux , :logo)");
        $requete->execute([
            "nom_jeux" => $j->getNom_jeux(),
            "configuration_minimal" => $j->getConfig_minimal(),
            "configuration_requise" => $j->getConfig_requise(),
            "description_jeux" => $j->getDescription(),
            "logo" => $j->getLogo()
        ]);
        $resultats = $requete->fetchAll(PDO::FETCH_ASSOC);
        return self::$pdo->lastInsertId();
    }



    public function modifier(Jeux $jeux): void {
        $requete = self::$pdo->prepare("
        UPDATE Jeux
        SET nom_jeux = :nom_jeux,configuration_minimal = :configuration_minimal,configuration_requise = :configuration_requise,
        description_jeux = :description_jeux,logo = :logo
        WHERE id_jeux = :id_jeux
    ");

        $requete->execute(["nom_jeux" => $jeux->getNom_jeux(),
            "configuration_minimal" => $jeux->getConfig_minimal(),
            "configuration_requise" => $jeux->getConfig_requise(),
            "description_jeux" => $jeux->getDescription(),
            "logo" => $jeux->getLogo(),
            "id_jeux" => $jeux->getId()
        ]);
    }

    public function supprimer(int $id_jeux): void{
        $requete = self::$pdo->prepare("DELETE FROM Detient WHERE id_jeux = :id_jeux");
        $requete->execute(['id_jeux' => $id_jeux]);

        $requete = self::$pdo->prepare("
        DELETE FROM Donne_avis
        WHERE id_jeux = :id_jeux");

        $requete->execute([
            "id_jeux" => $id_jeux
        ]);

        $requete = self::$pdo->prepare("DELETE FROM Developper WHERE id_jeux = :id_jeux");
        $requete->execute(['id_jeux' => $id_jeux ]);

        $requete = self::$pdo->prepare("SELECT id_discussion FROM Discussion WHERE id_jeux = :id_jeux");//modifier pour que chaque discussion s'occupe de la suppression de ses messages
        $requete->execute(['id_jeux' => $id_jeux ]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        foreach ($lignes as $ligne) {
            $this->discussionRepository->supprimerDiscussion($ligne['id_discussion']);
        }


        $requete = self::$pdo->prepare("DELETE FROM Jeux WHERE id_jeux = :id_jeux");

        $requete->execute(["id_jeux" => $id_jeux]);

    }
    public function relationDevelopper(int $id_jeux, int $id_studio): void//le studio qui à créer le jeu
    {
        $requete = self::$pdo->prepare('INSERT INTO Developper (id_jeux, id_studio)VALUES (:id_jeux, :id_studio)');
        $requete->execute(['id_jeux' => $id_jeux, 'id_studio' => $id_studio]);
    }
    public function supprimerrelationDevelopper(int $id_jeux ,array $id_studios): void{
        $requete = self::$pdo->prepare('DELETE FROM Developper WHERE id_jeux = :id_jeux');// supprime tt les relations
        $requete->execute(['id_jeux' => $id_jeux]);
        $requete = self::$pdo->prepare('INSERT INTO Developper (id_jeux, id_studio)VALUES (:id_jeux, :id_studio)');// crée des nouvelles relations
        foreach ($id_studios as $id_studio) {
            $requete->execute(['id_jeux' => $id_jeux, 'id_studio' => $id_studio]);
        }

    }


    public function findStudioByJeux(int $id_jeux): array // pour recup le studio de la relation faire la meme dans Studio mais pour une liste de jeu
    {
        $requete = self::$pdo->prepare('SELECT id_studio FROM Developper WHERE id_jeux = :id_jeux');
        $requete->execute(['id_jeux' => $id_jeux]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        $studios = [];

        foreach ($lignes as $ligne) {
            $requete = self::$pdo->prepare('SELECT * FROM Studio WHERE id_studio = :id_studio');
            $requete->execute(['id_studio' => $ligne['id_studio']]);// ligne est le tableau qui a un id qui est stockés dans la liste d'id de lignes
            $studio = $requete->fetch(PDO::FETCH_ASSOC);//on recupère 1 studio en array , il contient id ,nom et nbAbonne
            if ($studio !== false) {//si sa a marché
                $studios[] = StudioRepository::versStudio($studio);
            }
        }

        return $studios;// retourne les studios correspondant
    }
    public static function versJeux(array $ligne): Jeux
    {
        return new Jeux((int)$ligne['id_jeux'], $ligne['nom_jeux'],$ligne['configuration_minimal'],$ligne['configuration_requise'],$ligne['description_jeux'] ,$ligne['logo']);
    }


    public function donner_avis(int $id_utilisateur ,int $id_jeux ,  string $description_avis , int $note): void{
        $requete = self::$pdo->prepare("INSERT INTO Donne_avis (id_utilisateur , id_jeux  , description_avis , note )VALUES (:id_utilisateur , :id_jeux , :description_avis , :note)");

        $requete->execute([
            "id_utilisateur" => $id_utilisateur,
            "id_jeux" => $id_jeux,
            "description_avis" => $description_avis,
            "note" => $note
        ]);
    }

    public function modifier_avis(int $id_utilisateur, int $id_jeux, string $description_avis, int $note): void
    {
        $requete = self::$pdo->prepare("
        UPDATE Donne_avis
        SET description_avis = :description_avis,
            note = :note
        WHERE id_utilisateur = :id_utilisateur
        AND id_jeux = :id_jeux
    ");

        $requete->execute([
            "id_utilisateur" => $id_utilisateur,
            "id_jeux" => $id_jeux,
            "description_avis" => $description_avis,
            "note" => $note
        ]);
    }


    public function supprimer_avis(int $id_utilisateur, int $id_jeux): void {

        $requete = self::$pdo->prepare("DELETE FROM Donne_avis
        WHERE id_utilisateur = :id_utilisateur
        AND id_jeux = :id_jeux
    ");

        $requete->execute([
            "id_utilisateur" => $id_utilisateur,
            "id_jeux" => $id_jeux
        ]);
    }


    public function adejaposterunavis(int $id_utilisateur , int $id_jeux): bool{
        $requete = self::$pdo->prepare("
        SELECT COUNT(*)
        FROM Donne_avis
        WHERE id_utilisateur = :id_utilisateur
        AND id_jeux = :id_jeux
    ");

        $requete->execute([
            "id_utilisateur" => $id_utilisateur,
            "id_jeux" => $id_jeux
        ]);

        return $requete->fetchColumn() > 0;
    }



    public function resultat_avis(int $id_jeux): array {
        $requetes = "SELECT 
                Donne_avis.id_utilisateur,
                    nom_utilisateur,
                    note,
                   description_avis
            FROM Donne_avis
            INNER JOIN Utilisateur
            ON Donne_avis.id_utilisateur = Utilisateur.id_utilisateur
            WHERE Donne_avis.id_jeux = :id_jeux";

        $resultats = self::$pdo->prepare($requetes);
        $resultats->execute(['id_jeux' => $id_jeux]);

        return $resultats->fetchAll(PDO::FETCH_ASSOC);
    }

    public function enregistrerVisite(int $id_utilisateur, int $id_jeux): void{
        $requete = self::$pdo->prepare(
            "INSERT OR IGNORE INTO Visite (id_utilisateur, id_jeux) VALUES (:id_utilisateur, :id_jeux)"
        );
        $requete->execute([
            "id_utilisateur" => $id_utilisateur,
            "id_jeux" => $id_jeux
        ]);
    }

    public function modifier_studio(int $idJeux, array $idStudios): void
    {

        //DELETE FROM Studio INNER JOIN Developper on id_studio = Developper.id_studio INNER JOIN Jeux on Developper.id_jeux = Jeux.id_jeux where id_jeux = :id_jeux and id_studio = :id_studio;

        $studios= self::findStudioByJeux($idJeux);



        $requeteII = "INSERT INTO Studio INNER JOIN Developper on id_studio = Developper.id_studio INNER JOIN Jeux on Developper.id_jeux = Jeux.id_jeux where id_jeux = :id_jeux and id_studio = :id_studio VALUES(:id_studio)";

        $resultat = self::$pdo->prepare($requeteII);

        foreach ($idStudios as $idStudio) {

            $resultat->execute(['id_studio' => $idStudio]);
        }
    }

    public function findAllGenres(): array{
        return self::$pdo->query("SELECT id_genre, Genre FROM Genre ORDER BY Genre")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findGenresByJeux(int $id_jeux): array{
        $requete = self::$pdo->prepare("
        SELECT g.id_genre, g.Genre
        FROM Genre g
        JOIN Detient d ON d.id_genre = g.id_genre
        WHERE d.id_jeux = :id_jeux
        ORDER BY g.Genre");
        $requete->execute(['id_jeux' => $id_jeux]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function remplacerGenres(int $id_jeux, array $id_genres): void{
        self::$pdo->beginTransaction();
        $requete = self::$pdo->prepare("DELETE FROM Detient WHERE id_jeux = :id_jeux");
        $requete->execute(['id_jeux' => $id_jeux]);

        $requete = self::$pdo->prepare("INSERT OR IGNORE INTO Detient (id_jeux, id_genre) VALUES (:id_jeux, :id_genre)");
        foreach ($id_genres as $id_genre) {
            $requete->execute(['id_jeux' => $id_jeux, 'id_genre' => $id_genre]);
        }
        self::$pdo->commit();
    }

}