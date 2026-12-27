<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Utilisateur.php';

class UtilisateurRepository extends BDD
{
    public function findById(int $id): ?Utilisateur
    {
        $requete = self::$pdo->prepare('SELECT * FROM Utilisateur WHERE id_utilisateur = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : self::versUtilisateur($ligne);
    }

    public function findByEMail(string $email): ?Utilisateur
    {
        $requete = self::$pdo->prepare('SELECT * FROM Utilisateur WHERE email = :email');
        $requete->execute(['email' => $email]);
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);
        return $ligne === false ? null : self::versUtilisateur($ligne);
    }

    private static function versUtilisateur(array $ligne): Utilisateur
    {
        return new Utilisateur((int)$ligne['id_utilisateur'], $ligne['nom_utilisateur'], $ligne['email'], $ligne['mot_de_passe'],
            (int)$ligne['id_role'] , $ligne['photo_profil'] , $ligne['photo_banniere'] , $ligne['description']);
    }

    public function inscrire(Utilisateur $utilisateur): void
    {

        $motdepassedevenuhash = password_hash($utilisateur->getMDP(), PASSWORD_DEFAULT);
        $requete = self::$pdo->prepare('INSERT INTO Utilisateur(nom_utilisateur, email, mot_de_passe ,id_role , photo_profil , photo_banniere , description ) VALUES (:nom_utilisateur, :email, :mot_de_passe_hash, :role , :photo_profil , :photo_banniere , :description )');
        $requete->execute(['nom_utilisateur' => $utilisateur->getNom(), 'email' => $utilisateur->getEMail(), 'mot_de_passe_hash' => $motdepassedevenuhash, 'role' => $utilisateur->getRole(), 'photo_profil' => $utilisateur->getPhoto() ?? 'images/photo_default.png', 'photo_banniere' => $utilisateur->getBanniere() ?? 'images/banniere_default.png', 'description' => $utilisateur->getDesc()]);


    }

    public function findAll(): array
    {
        $requete = self::$pdo->query('SELECT id_utilisateur, nom_utilisateur, email,mot_de_passe, id_role FROM Utilisateur ORDER BY nom_utilisateur');
        $utilisateurs = [];
        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
            $utilisateurs[] = $this->versUtilisateur($ligne);
        }
        return $utilisateurs;
    }

    public function modifierProfil(Utilisateur $utilisateur): void
    {
        $requete = self::$pdo->prepare('UPDATE Utilisateur SET email = :email, photo_profil = :photo_profil,photo_banniere = :photo_banniere,description = :description WHERE id_utilisateur = :id_utilisateur');

        $requete->execute(['email' => $utilisateur->getEMail(), 'photo_profil' => $utilisateur->getPhoto(), 'photo_banniere' => $utilisateur->getBanniere(), 'description' => $utilisateur->getDesc(), 'id_utilisateur' => $utilisateur->getId()]);
    }


}