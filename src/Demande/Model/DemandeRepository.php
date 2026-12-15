<?php
require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Demande.php';

class DemandeRepository extends BDD{


    private const ROLE_ADMIN = 1;

    private const SELECT = "SELECT d.* , u.nom_utilisateur , j.nom_jeux
                            FROM Demande d
                            JOIN Utilisateur u ON u.id_utilisateur = d.id_utilisateur
                            LEFT JOIN Jeux j ON j.id_jeux = d.id_jeux";

    // renvoie l'id_role de l'utilisateur, ou null s'il n'existe pas
    public function findRole(int $id_utilisateur): ?int{
        $requete = self::$pdo->prepare("SELECT id_role FROM Utilisateur WHERE id_utilisateur = :id_utilisateur");
        $requete->execute(["id_utilisateur" => $id_utilisateur]);
        $role = $requete->fetchColumn();
        if($role === false){
            return null;
        }
        return (int) $role;
    }

    public function findById(int $id_demande): ?Demande{
        $requete = self::$pdo->prepare(self::SELECT . " WHERE d.id_demande = :id_demande");
        $requete->execute(["id_demande" => $id_demande]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);
        if($ligne === false){
            return null;
        }
        return Demande::fromArray($ligne);
    }

    public function findByUtilisateur(int $id_utilisateur): array{
        $requete = self::$pdo->prepare(self::SELECT . " WHERE d.id_utilisateur = :id_utilisateur ORDER BY d.id_demande DESC");
        $requete->execute(["id_utilisateur" => $id_utilisateur]);
        $demandes = [];
        foreach($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne){
            $demandes[] = Demande::fromArray($ligne);
        }
        return $demandes;
    }

    public function findByStatut(string $statut): array{
        $requete = self::$pdo->prepare(self::SELECT . " WHERE d.statut = :statut ORDER BY d.id_demande DESC");
        $requete->execute(["statut" => $statut]);
        $demandes = [];
        foreach($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne){
            $demandes[] = Demande::fromArray($ligne);
        }
        return $demandes;
    }

    public function creer(Demande $d): int{
        $requete = self::$pdo->prepare("INSERT INTO Demande (type_demande , statut , date_demande , description_demande , nom_jeux_propose , description_jeux_propose , configuration_minimal_propose , configuration_requise_propose , logo_propose , id_utilisateur , id_jeux , id_studio)
                                        VALUES (:type_demande , :statut , :date_demande , :description_demande , :nom_jeux_propose , :description_jeux_propose , :configuration_minimal_propose , :configuration_requise_propose , :logo_propose , :id_utilisateur , :id_jeux , :id_studio)");
        $requete->execute([
            "type_demande" => $d->getType() ,
            "statut" => $d->getStatut() ,
            "date_demande" => $d->getDate() ,
            "description_demande" => $d->getDescription() ,
            "nom_jeux_propose" => $d->getNom_propose() ,
            "description_jeux_propose" => $d->getDescription_propose() ,
            "configuration_minimal_propose" => $d->getConfig_minimal_propose() ,
            "configuration_requise_propose" => $d->getConfig_requise_propose() ,
            "logo_propose" => $d->getLogo_propose() ,
            "id_utilisateur" => $d->getId_utilisateur() ,
            "id_jeux" => $d->getId_jeux() ,
            "id_studio" => $d->getId_studio()
        ]);
        return (int) self::$pdo->lastInsertId();
    }

    // ne change que les demandes encore en cours : renvoie false si elle a deja ete traitee
    public function changerStatut(int $id_demande , string $statut): bool{
        $requete = self::$pdo->prepare("UPDATE Demande SET statut = :statut WHERE id_demande = :id_demande AND statut = 'en_cours'");
        $requete->execute(["statut" => $statut , "id_demande" => $id_demande]);
        return $requete->rowCount() === 1;
    }

    // retire le lien vers un jeu avant sa suppression (sinon ON DELETE CASCADE supprimerait aussi les demandes)
    public function detacherJeu(int $id_jeux): void{
        $requete = self::$pdo->prepare("UPDATE Demande SET id_jeux = NULL WHERE id_jeux = :id_jeux");
        $requete->execute(["id_jeux" => $id_jeux]);
    }

    public function notifier(int $id_utilisateur , int $id_demande , string $description): void{
        $requete = self::$pdo->prepare("INSERT OR REPLACE INTO Notification_demande (id_utilisateur , id_demande , date_notif_demande , description_notif_demande , lue)
                                        VALUES (:id_utilisateur , :id_demande , :date_notif , :description , 0)");
        $requete->execute([
            "id_utilisateur" => $id_utilisateur ,
            "id_demande" => $id_demande ,
            "date_notif" => date('Y-m-d') ,
            "description" => $description
        ]);
    }

    public function notifierAdmins(int $id_demande , string $description): void{
        $requete = self::$pdo->prepare("SELECT id_utilisateur FROM Utilisateur WHERE id_role = :id_role");
        $requete->execute(["id_role" => self::ROLE_ADMIN]);
        foreach($requete->fetchAll(PDO::FETCH_COLUMN) as $id_admin){
            $this->notifier((int) $id_admin , $id_demande , $description);
        }
    }

    public function findNotifications(int $id_utilisateur): array{
        $requete = self::$pdo->prepare("SELECT id_demande , date_notif_demande , description_notif_demande , lue
                                        FROM Notification_demande
                                        WHERE id_utilisateur = :id_utilisateur
                                        ORDER BY date_notif_demande DESC , id_demande DESC");
        $requete->execute(["id_utilisateur" => $id_utilisateur]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function compterNotificationsNonLues(int $id_utilisateur): int{
        $requete = self::$pdo->prepare("SELECT COUNT(*) FROM Notification_demande WHERE id_utilisateur = :id_utilisateur AND lue = 0");
        $requete->execute(["id_utilisateur" => $id_utilisateur]);
        return (int) $requete->fetchColumn();
    }

    public function marquerNotificationsLues(int $id_utilisateur): void{
        $requete = self::$pdo->prepare("UPDATE Notification_demande SET lue = 1 WHERE id_utilisateur = :id_utilisateur");
        $requete->execute(["id_utilisateur" => $id_utilisateur]);
    }

    public function commencerTransaction(): void{
        self::$pdo->beginTransaction();
    }

    public function validerTransaction(): void{
        self::$pdo->commit();
    }

    public function annulerTransaction(): void{
        if(self::$pdo->inTransaction()){
            self::$pdo->rollBack();
        }
    }

}