<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Message/Model/MessageRepository.php';
Class DiscussionRepository extends BDD
{
    private MessageRepository $messageRepository;

    public function __construct()
    {
        parent::__construct();
        $this->messageRepository = new MessageRepository();
    }

    public function findById(int $id): ?Discussion
    {
        $requete = self::$pdo->prepare('SELECT * FROM Discussion WHERE id_discussion = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : self::versDiscussion($ligne);
    }

    public static function versDiscussion(array $ligne): Discussion
    {
        return new Discussion((int)$ligne['id_discussion'], (int)$ligne['id_createur'],$ligne['titre'],(int)$ligne['id_jeux']);
    }

    public function findAllDiscussion() : array //toute les discussions
    {
        $requete = self::$pdo->query('SELECT * FROM Discussion ');
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        $discussions = [];
        foreach ($lignes as $ligne) {
            $discussions[] = self::versDiscussion($ligne);
        }
        return $discussions;
    }

    public function findAllDiscussionEnFonctionDuJeu(int $id_jeux) : array //toute les discussions avec l'id du jeux correspondant
    {
        $requete = self::$pdo->query('SELECT * FROM Discussion where id_jeux = :id_jeux');
        $requete->execute(["id_jeux" => $id_jeux]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        $discussions = [];
        foreach ($lignes as $ligne) {
            $discussions[] = self::versDiscussion($ligne);
        }
        return $discussions;
    }


    public function creerDiscussion(Discussion $discussion): void
    {
        $requete = self::$pdo->prepare('INSERT INTO Discussion(id_createur,titre,id_jeux) VALUES (:id_createur,:titre,:id_jeux)');
        $requete->execute(['id_createur' => $discussion->getIdCreateur(),'titre' => $discussion->getTitre(),'id_jeux' => $discussion->getIdJeux()]);
    }

    public function supprimerDiscussion(int $d):int {//une discussion supprime c propre message
        $id_jeux = $this->findById($d)->getIdJeux();

        $requete = self::$pdo->prepare("SELECT id_message FROM Message WHERE id_discussion = :id_discussion");
        $requete->execute(['id_discussion' => $d ]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        foreach ($lignes as $ligne) {
            $this->messageRepository->supprimerMessage($ligne['id_message']);
        }


        $requete = self::$pdo->prepare("DELETE FROM Discussion WHERE id_discussion = :id_discussion");
        $requete->execute(["id_discussion" => $d]);
        return $id_jeux;
    }









}
