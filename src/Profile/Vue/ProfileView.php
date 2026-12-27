<?php

require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';


class ProfileView extends Vue{
    public function __construct()
    {

    }
    public function afficherProfile(Utilisateur $utilisateur){
    $this->debutContenu();

    $photo = $utilisateur->getPhoto() ?: 'images/photo_default.png';
    $banniere = $utilisateur->getBanniere() ?: 'images/banniere_default.png';

    ?>



        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="panel panel-white profile-widget">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="image-container bg2" style="background-image:url('../data/<?= e($banniere) ?>')">
                                    <img src="../data/<?= e($photo) ?>" class="avatar" alt="avatar">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="details">
                                    <h4><?= e($utilisateur->getNom()) ?><i class="fa fa-sheild"></i></h4>
                                    <div class="email">
                                        <h3>Adresse Mail : <?= e($utilisateur->getEMail()) ?></h3>
                                    </div>
                                    <div class="description" >
                                        <h4>Description: </h4>
                                        <?= e($utilisateur->getDesc() ?? 'Bienvenue sur Forum mais Pas Forum! Pas de description pour le moment.') ?>
                                    </div>
                                    <div class="mg-top-10">
                                        <a href="index.php?module=profile&route=formulaire_modification" class="btn btn-success">Modifier</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

        <?php
        $this->afficherPage("Profile");
}


public function afficherFormulaireModification(Utilisateur $utilisateur): void {
    $this->debutContenu();

    $photo = $utilisateur->getPhoto() ?: 'images/photo_default.png';
    $banniere = $utilisateur->getBanniere() ?: 'images/banniere_default.png';

    ?>

    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-8">
                <div class="panel panel-white profile-widget">
                    <div class="row">

                        <div class="col-sm-12">
                            <div class="image-container bg2" style="background-image:url('../data/<?= e($banniere) ?>')">
                                <img src="../data/<?= e($photo) ?>" class="avatar" alt="avatar">
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="details">

                                <form action="index.php?module=profile&route=modifier" method="POST" enctype="multipart/form-data">

                                    <label>Photo de profil</label>
                                    <input type="file" name="photo" class="form-control">

                                    <label>Banniere</label>
                                    <input type="file" name="banniere" class="form-control">

                                    <label>Adresse mail</label>
                                    <input type="text" id="email" maxlength="256" name="email" class="form-control" placeholder="Exemple : Test@mail.com"  required value="<?=e($utilisateur->getEMail() ?? '')?>">
                                    <div id="email_restant"></div>

                                    <label>Description</label>
                                    <textarea id="description" maxlength="256" rows='5' name="description" class="form-control" placeholder="Exprimez vous !"><?= e($utilisateur->getDesc()  ?? 'Bienvenue sur Forum mais Pas Forum! Pas de description pour le moment.') ?></textarea>
                                    <div id="restant"></div>

                                    <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">

                                    <div class="mg-top-10">
                                        <button type="submit" class="btn btn-success">Enregistrer</button>
                                        <a href="index.php?module=profile&route=detail" class="btn btn-secondary">Annuler</a>
                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $this->afficherPage("Modifier mon profil");
}





}