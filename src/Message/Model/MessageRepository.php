<?php


require_once __DIR__ . '/../../Commun/BDD.php';

Class MessageRepository extends BDD
{

    public function findById(int $id): ?Message
    {
        $requete = self::$pdo->prepare('SELECT * FROM Message WHERE id_message = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : self::versMessage($ligne);
    }

    public static function versMessage(array $ligne): Message
    {
        return new Message((int)$ligne['id_message'], (int)$ligne['id_utilisateur'],$ligne['contenu'],(int)$ligne['id_discussion'],$ligne['date_message']);
    }
    public function findAllMessageEnFonctionDelaDiscussion(int $id_disc) : array
    {
        $requete = self::$pdo->query('SELECT * FROM Message where id_discussion = :id_disc');
        $requete->execute(["id_disc" => $id_disc]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        $messages = [];
        foreach ($lignes as $ligne) {
            $messages[] = self::versMessage($ligne);
        }
        return $messages;
    }

    public function creerMessage(Message $message): void
    {
        $requete = self::$pdo->prepare('INSERT INTO Message(id_utilisateur,contenu,id_discussion,date_message) VALUES (:id_createur,:contenue,:id_discussion,CURRENT_DATE)');
        $requete->execute(['id_createur' => $message->getIdCreateur(),'contenue' => $message->getContenueMessage(),'id_discussion' => $message->getIdDiscussion()]);
    }

    public function supprimerMessage(int $d):int {
        $requete = self::$pdo->prepare("DELETE FROM Message WHERE id_message = :id_message");
        $requete->execute(["id_message" => $d]);
        return $d;
    }
}
