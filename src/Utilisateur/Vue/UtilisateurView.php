<?php
require_once __DIR__ . '/../Model/Utilisateur.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class UtilisateurView extends Vue
{


    public function afficherFormulaireInscription(): void {
        $this->debutContenu();
        ?>
        <div class="boite-centrer">
            <a class="icone-personne"><i id="grand" class="bi bi-person-fill "></i></a>
            <h1>Inscription</h1>
            <div class="form-group div-infoDuCompte">
                <form action="index.php?module=utilisateur&route=inscrire" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text" ><label for="nom" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-person-fill"></i></label></div>
                        </div>
                        <input type="text" class="form-control form-control-lg" id="nom" name="nom" placeholder="Nom Utilisateur" required>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text" ><label for="email" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-envelope-fill"></i></label></div>
                        </div>
                        <input type="text" class="form-control form-control-lg" id="email" name="email" placeholder="Adresse Mail" required>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text" ><label for="mot_de_passe_hash" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-lock-fill"></i></label></div>
                        </div>
                        <input type="password" class="form-control form-control-lg" id="mot_de_passe_hash" name="mot_de_passe_hash" placeholder="Mot De Passe" required>
                    </div>
                    <button type="submit" id="boutonInscriptionConnexion" class="btn mb-2 btn-lg btn-block ">Inscription</button>
                </form>
                <p>Un compte ? <a href="index.php?module=utilisateur&amp;route=connecter">Connecte toi</a></p>
            </div>
        </div>
        <?php


        $this->afficherPage('Les Inscription utilisateur');
    }
    public function afficherFormulaireConnexion(): void {
        $this->debutContenu();
        ?>
        <div class="boite-centrer">
            <a class="icone-personne"><i id="grand" class="bi bi-person-fill "></i></a>
            <h1>Connexion</h1>
            <div class="form-group div-infoDuCompte">
            <form action="index.php?module=utilisateur&route=connecter" method="post" enctype="multipart/form-data">
                <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                    <div class="input-group-text" ><label for="nom" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-person-fill"></i></label></div>
                    </div>
                    <input type="text" class="form-control form-control-lg" id="nom" name="nom" placeholder="Nom Utilisateur" required>
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text" ><label for="email" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-envelope-fill"></i></label></div>
                    </div>
                    <input type="text" class="form-control form-control-lg" id="email" name="email" placeholder="Adresse Mail" required>
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text" ><label for="mot_de_passe_hash" class="col-sm-2 mb-0"><i id="icone-couleur-fond" class="bi bi-lock-fill"></i></label></div>
                    </div>
                    <input type="password" class="form-control form-control-lg" id="mot_de_passe_hash" name="mot_de_passe_hash" placeholder="Mot De Passe" required>
                </div>
                <button type="submit" id="boutonInscriptionConnexion" class="btn mb-2 btn-lg btn-block ">Connexion</button>
            </form>
            <p>Pas de compte ? <a href="index.php?module=utilisateur&amp;route=inscrire">Inscris toi</a></p>
            </div>
        </div>
        <?php
        $this->afficherPage('Les Connexion utilisateur');
    }
    public function afficherListeDesInscrit(array $utilisateurs)
    {
        $this->debutContenu();
        ?>

        <h1>utilisateurs</h1>
        <?php
        foreach ($utilisateurs as $utilisateur) {
            ?>
            <section>
                <h2>Nom : <?= e($utilisateur->getNom()) ?></h2>
                <p>id : <?= $utilisateur->getID() ?></p>
                <p>Email : <?= e($utilisateur->getEMail()) ?></p>
                <p>mdp : <?= $utilisateur->getMDP() ?></p>
                <p>id Rôle : <?= $utilisateur->getRole() ?></p>
            </section>
            <?php
        }
        ?>
        <?php
        $this->afficherPage('Les utilisateurs inscrit');
    }



    public function connexionAutoAdmin(){
        $this->debutContenu();
        ?>
        <h1>Connexion</h1>
        <form action="index.php?module=utilisateur&route=connecter" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="a" readonly required>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="c" readonly required>
            <label for="mot_de_passe_hash">Mot de passe</label>
            <input type="password" id="mot_de_passe_hash" name="mot_de_passe_hash" value="b" readonly required>
            <button type="submit">connecte</button>
        </form>


        <?php
        $this->afficherPage('Les Connexion admin auto');
    }
    public function connexionAutoUtilisateurABC(){
        $this->debutContenu();
        ?>
        <h1>Connexion</h1>
        <form action="index.php?module=utilisateur&route=connecter" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="a" readonly required>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="b" readonly required>
            <label for="mot_de_passe_hash">Mot de passe</label>
            <input type="password" id="mot_de_passe_hash" name="mot_de_passe_hash" value="c" readonly required>
            <button type="submit">connecte</button>
        </form>


        <?php
        $this->afficherPage('Les Connexion utilisateur auto');
    }

}