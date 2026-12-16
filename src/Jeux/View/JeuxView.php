<?php
require_once __DIR__ . '/../../Discussion/View/DiscussionVue.php';
require_once __DIR__ . '/../../Studio/Model/Studio.php';
require_once __DIR__ . '/../Model/Jeux.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class JeuxView extends Vue
{
    private DiscussionVue $discussionVue;
    public function __construct()
    {
        $this->discussionVue = new DiscussionVue();
    }

    public function afficherListe(array $jeux , array $contexte): void
    {   $this->debutContenu();
        ?>
        <?php
        foreach ($jeux as $j) {
            ?>
            <p>
                <a href="index.php?module=jeux&route=detail&id_jeux=<?= $j->getId() ?>"><?= e($j->getNom_jeux()) ?></a><br>

                <?php
                if (!empty($contexte['droits']['modifier'])){
                    ?>

                    <a href="index.php?module=jeux&route=formulaire_modification&id_jeux=<?= $j->getId() ?>"> Modifier </a>

                    <?php
                }
                ?>

            </p>


            <?php
        }

        ?>
        <?php

        ?>

        <?php
        if (!empty($contexte['droits']['ajouter'])){
            ?>

            <a href="index.php?module=jeux&route=formulaire_ajout">Ajouter</a>
            <?php
        }


        $this->afficherPage('Listes des jeux');
    }
    public function afficherDetail(?Jeux $jeux, array $studios, array $extension, array $avis, array $contexte, array $discussions, array $genres = []): void
    {

        $this->debutContenu();
        ?>
        <?php if ($jeux == null) { ?>
        <p>Erreur en affichant le detail du jeux</p>
    <?php } else {

        $logo = $jeux->getLogo();
        //$logosAutorises = ['logos/iut-montreuil.svg','logos/iut-villetaneuse.svg','logos/iut-paris.svg'];
        //$fourni = in_array($logo , $logosAutorises , true);z
        $envoye = preg_match('~\Aimages/[a-f0-9]{32}\.(png|jpg|svg)\z~',$logo) === 1;

        $existe = $envoye && is_file(__DIR__ . '/../../../data/' . $logo);

        ?>







        <!-- Version bootstrap  !-->



        <div class="container my-4 ms-2">
            <h4 class="text-white bg-dark p-3 mb-0 rounded-top ">Profile du Jeux</h4>
            <table class="table table-hover table-dark">
                <thead>
                <tr>
                    <th></th>
                    <td></td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <th scope="row">Intitulé du jeux</th>
                    <td><?= e($jeux->getNom_jeux()) ?></td>
                </tr>
                <tr>
                    <th class="table-active" scope="row">Configuration Minimal</th>
                    <td class="table-active"><?= e($jeux->getConfig_minimal()) ?></td>

                </tr>
                <tr>
                    <th scope="row">Configuration Requise</th>
                    <td><?= e($jeux->getConfig_requise()) ?></td>

                </tr>

                <tr>

                </tr>
                </tbody>
            </table>
        </div >


        <?php if ($existe) {
            $src = '../data/' . $logo;
            ?>

            <div class="container-fluid carte_jeux">
                <div class=" card p-3"  style="width: 18rem ">
                    <img class="card-img-top" src="<?=  e($src)  ?>"  alt="Card image cap">
                </div>
            </div>

        <?php } else { ?>
            <p>Logo indisponible</p>
        <?php } ?>

        <div id="accordion" class="taille-accordeon mx-auto">
            <div class="card">
                <div class="card-header" id="headingOne">
                    <h2 class="mb-0">
                        <button id="logo-pivotation" class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            <span class="material-icons align-middle">expand_more</span>   Descriptif du jeux   <span class="material-icons align-middle">expand_more</span>
                        </button>
                    </h2>
                </div>

                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                    <div class="card-body">
                        <?= e($jeux->getDescription()) ?>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">

            <?php
            self::afficherRelationStudioJeux($studios);
            ?>
        </div>

        <div class="container my-3">
            <h2>Genre(s)</h2>
            <?php if (empty($genres)) { ?>
                <p>Aucun genre renseigné</p>
            <?php } else { foreach ($genres as $g) { ?>
                <span class="badge badge-primary mr-1"><?= e($g['Genre']) ?></span>
            <?php } } ?>
        </div>
        <?php
        if (!empty($contexte['droits']['modifier'])){
            ?>

            <a href="index.php?module=jeux&route=formulaire_modification&id_jeux=<?= e($jeux->getId()) ?>"> Modifier </a><br>

            <?php
        }
        ?>

        <?php
        if (!empty($contexte['droits']['supprimer'])){
            ?>
            <form method="post" action="index.php?module=jeux&route=supprimer"><br>
                <input type="hidden" name="id_jeux" value="<?=  e($jeux->getId()) ?>">
                <input type="hidden" name="jeton" value="<?=  e(Csrf::jeton())  ?>">
                <button  type="submit">Supprimer</button></form>
            <?php
        }
        ?>

        <?php
        $idUtilisateurConnecte = $_SESSION['id_utilisateur'] ?? null;
        $dejaposter = false;

        foreach ($avis as $a) {
            if ($idUtilisateurConnecte !== null && (int)$a['id_utilisateur'] === (int)$idUtilisateurConnecte) {
                $dejaposter = true;
                break;
            }
        }
        ?>

        <?php if (!$dejaposter) { ?>

            <div id="accordionDonnerAvis">
                <div class="card">
                    <div class="card-header" id="headingDonnerAvis">
                        <h2 class="mb-0">
                            <button id="logo-pivotation" class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseDonnerAvis" aria-expanded="true" aria-controls="collapseDonnerAvis">
                                <span class="material-icons align-middle fleche-pivot">expand_more</span>
                                Donner un avis
                                <span class="material-icons align-middle">rate_review</span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseDonnerAvis" class="collapse show" aria-labelledby="headingDonnerAvis" data-parent="#accordionDonnerAvis">
                        <div class="card-body">
                            <form method="post" action="index.php?module=jeux&route=donner_avis">
                                <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                                <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">

                                <div class="stars">
                                    <?php for ($i = 5; $i >= 1; $i--) { ?>
                                        <input type="radio" name="note" id="star<?= $i ?>" value="<?= $i ?>" required>
                                        <label for="star<?= $i ?>" class="star"></label>
                                    <?php } ?>
                                </div>

                                <div class="form-group">
                                    <label for="description_avis">Mettre un commentaire :</label>
                                    <textarea class="form-control" id="description_avis" rows="5" name="description_avis" placeholder="Vous ne pouvez ajouter qu’un seul avis ! Modifier et supprimer est possible aussi"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Envoyer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


        <?php } else { ?>

            <?php foreach ($avis as $a) { ?>

                <?php if ($a['id_utilisateur'] === $idUtilisateurConnecte) { ?>
                    <div class="card">
                        <div class="card-header" ">
                        <h3 class="mb-0">
                            Votre comentaire
                        </h3>
                    </div>
                    <dt>(Vous)Utilisateur : <?= e($a['nom_utilisateur']) ?></dt>
                    <dd>Note attribuée : <?= e($a['note']) ?> /5</dd>
                    <dd>Commentaire : <?= e($a['description_avis']) ?></dd>
                    </div>



                    <div id="accordionmodifierAvis">
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h2 class="mb-0"> Modifier l'avis
                                    <button  class="btn badge-pill btn-primary btn-info btn-link w-5  text-left collapsed " type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        <span class="material-icons align-middle">edit</span>
                                    </button>
                                </h2>
                            </div>

                            <div id="collapseThree" class="collapse " aria-labelledby="headingThree" data-parent="#accordionmodifierAvis">
                                <div class="card-body">
                                    <form method="post" action="index.php?module=jeux&route=donner_avis">
                                        <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                                        <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">

                                        <label for="description_avis">Modifier la note :</label>
                                        <div class="stars">
                                            <?php for ($i = 5; $i >= 1; $i--) { ?>
                                                <input type="radio" name="note" id="star<?= $i ?>" value="<?= $i ?> "<?= ($a['note'] === $i) ? 'checked' : '' ?>  required>
                                                <label for="star<?= $i ?>" class="star"></label>




                                            <?php } ?>
                                        </div>

                                        <div class="form-group">
                                            <label for="description_avis">Modifier le commentaire :</label>
                                            <textarea class="form-control" id="description_avis" rows="5" name="description_avis" placeholder="Vous ne pouvez ajouter qu’un seul avis ! Modifier et supprimer est possible aussi"> <?= e($a['description_avis']) ?> </textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Modifier</button>
                                    </form>
                                    <br>
                                    <form method="post" action="index.php?module=jeux&route=supprimer_avis">
                                        <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                                        <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">
                                        <button class="btn badge-pill btn-danger" type="submit">Supprimer</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        <?php } ?>







        <div id="accordionAvis">
            <div class="card">
                <div class="card-header" id="headingTwo">
                    <h2 class="mb-0">
                        <button id="logo-pivotation" class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <span class="material-icons align-middle">expand_more</span>   Commentaire


                            <?php if (e(count($avis)) > 9){
                                echo"(9+)";
                            }else{
                                echo "(" . e((count($avis))) .")";
                            }?>
                            <span class="material-icons align-middle">expand_more</span>
                        </button>
                    </h2>
                </div>

                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionAvis">
                    <div class="card-body">
                        <form method="post" action="index.php?module=jeux&route=donner_avis">
                            <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                            <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">

                            <div class="card">
                                <?php foreach ($avis as $a) { ?>
                                    <dl>
                                        <dt>Utilisateur : <?= e($a['nom_utilisateur']) ?></dt>
                                        <dd>Note attribuée : <?= e($a['note']) ?> /5</dd>
                                        <dd>Commentaire : <?= e($a['description_avis']) ?></dd>
                                    </dl>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <?php
        //partie des discussions
        $this->discussionVue->afficherInfoDiscussion($jeux->getId(), $discussions);
        ?>

        <a href="index.php?module=catalogueJeu">Retour</a>



    <?php } ?>
        <?php
        $this->afficherPage("Afficher Details");
    }

    public function afficherFormulaireAjout(array $studios , array $contexte, array $genres = []): void{
        $this->debutContenu();
        ?>
        <form  id="formulaire-jeux" method="post" action="index.php?module=jeux&route=ajouter" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">

            <label for="nom_jeux">Nom</label>
            <input type ="text" required name="nom_jeux"><br>

            <fieldset>
                <legend>Studio développeur du jeu</legend>
                <?php foreach ($studios as $studio) { ?>
                    <div>
                        <input type="checkbox" name="id_studio[]"
                               id="studio<?= e((string) $studio->getIdStudio()) ?>"
                               value="<?= e((string) $studio->getIdStudio()) ?>">
                        <label for="studio<?= e((string) $studio->getIdStudio()) ?>">
                            <?= e($studio->getNomStudio()) ?>
                        </label>
                    </div>
                <?php } ?>
            </fieldset>
            <p id="erreur-studio" role="alert"></p>

            <fieldset>
                <legend>Genres</legend>
                <?php foreach ($genres as $g) { ?>
                    <div>
                        <input type="checkbox" name="id_genre[]"
                               id="genre<?= e((string) $g['id_genre']) ?>"
                               value="<?= e((string) $g['id_genre']) ?>">
                        <label for="genre<?= e((string) $g['id_genre']) ?>"><?= e($g['Genre']) ?></label>
                    </div>
                <?php } ?>
            </fieldset>
            <p id="erreur-genre" role="alert"></p>
            <br>
            <label for="logo">logo</label>
            <input type ="file"  name="logo" accept="image/png,image/jpeg,image/svg+xml" required><br>
            <label for="configuration_minimal">configuration minimal</label>
            <input type ="text" required  name="configuration_minimal"><br>
            <label for="configuration_requise">configuration requise</label>
            <input type ="text" required name="configuration_requise"><br>
            <textarea name="description_jeux" rows="5" cols="40" required placeholder="Description du jeu"></textarea><br>
            <button type="Submit"> Ajouter </button>
            <a href="index.php?module=catalogueJeu">Retour</a>
        </form>

        <?php
        if (!empty($contexte['droits']['ajouter'])){
            ?>

            <a href="index.php?module=jeux&route=formulaire_ajout">Ajouter</a>
            <?php
        }
        $this->afficherPage("Formulaire d'ajout");
    }

    public function afficherFormulaireModification(Jeux $j, array $studios, array $studioavantmodification, array $genres = [], array $genresDuJeu = []): void
    {
        $this->debutContenu();
        ?>
        <form method="post" action="index.php?module=jeux&route=modifier" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?=  e(Csrf::jeton())  ?>">

            <input type="hidden" name="id_jeux" value="<?=  $j->getId()  ?>">
            <label>Nom : </label>

            <input type="text" name="nom_jeux" required placeholder="Modifier Le Nom du jeu" value="<?=
            e($j->getNom_jeux(), ENT_QUOTES, 'UTF-8') ?>"><br>
            <label for="id_studio"> Studio développeur du jeu</label>

            <?php
            foreach ($studios as $studio){ ?>
                <div>
                    <?php
                    $aa = false;
                    foreach($studioavantmodification as $s) {
                        if ($aa === false && $studio->getIdStudio() === $s->getIdStudio()) {
                            $aa = true;
                        }
                    }?>
                    <?php if($aa === true){?>
                        <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>"  checked value="<?= $studio->getIdStudio() ?>">
                        <label for="studio<?= $studio->getIdStudio() ?>">
                            <?= e($studio->getNomStudio()) ?>

                        </label>
                    <?php }else{?>
                        <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>"   value="<?= $studio->getIdStudio() ?>">
                        <label for="studio<?= $studio->getIdStudio() ?>">
                            <?= e($studio->getNomStudio()) ?>
                        </label>
                        <?php

                    } ?>

                </div>
            <?php }
            ?>

            <fieldset>
                <legend>Genres</legend>
                <?php foreach ($genres as $g) { ?>
                    <div>
                        <input type="checkbox" name="id_genre[]"
                               id="genre<?= e((string) $g['id_genre']) ?>"
                               value="<?= e((string) $g['id_genre']) ?>"
                            <?= in_array($g['id_genre'], $genresDuJeu) ? 'checked' : '' ?>>
                        <label for="genre<?= e((string) $g['id_genre']) ?>"><?= e($g['Genre']) ?></label>
                    </div>
                <?php } ?>
            </fieldset>

            <br>
            <label for="logo">Logo</label>
            <input type ="file"  name="logo" accept="image/png,image/jpeg,image/svg+xml"><br>

            <label for="logoactuelle">Logo actuelle</label><br>
            <img src="../data/<?= e($j->getLogo(), ENT_QUOTES, 'UTF-8')  ?>" width="150"><br>


            <label>Configuration minimal : </label>
            <input type="text" name="configuration_minimal" required required placeholder="Modifier la configuration minimal" value="<?=  e($j->getConfig_minimal(), ENT_QUOTES, 'UTF-8') ?>"><br>
            <label>Configuration requise : </label>
            <input type="text" name="configuration_requise" required required placeholder="Modifier la configuration requise" value="<?=  e($j->getConfig_requise(), ENT_QUOTES, 'UTF-8') ?>"><br>
            <textarea name="description_jeux" rows="10" cols="40" required required placeholder="Modifier la desription du jeux" ><?= e($j->getDescription()) ?></textarea>

            <button type="Submit"> Modifier </button>


            <a href="index.php?module=jeux&route=detail&id_jeux=<?=  $j->getId()  ?>">Retour</a>
        </form>
        <?php
        $this->afficherPage('Formulaire de Modification');
    }


    public function afficherRelationStudioJeux(array $studios){//comme c'est appeler dans la methode details bah pas de debutContenue
        //mettre que le nom du studio affichés sois un lien vers le detail du studio

        ?>
        <h2>Studio(s)</h2>
        <ul>
            <?php

            foreach ($studios as $studio) {
            ?>
            <?php
            $logo = $studio->getLogoStudio();
            //$logosAutorises = ['logos/iut-montreuil.svg','logos/iut-villetaneuse.svg','logos/iut-paris.svg'];
            //$fourni = in_array($logo , $logosAutorises , true);z
            $envoye = preg_match('~\Alogo_Studio/[a-f0-9]{32}\.(png|jpg|svg)\z~',$logo) === 1;

            $existe = $envoye && is_file(__DIR__ . '/../../../data/' . $logo);

            ?>

            <?php if ($existe) {
            $src = '../data/' . $logo;

            ?>

            <!-- Profile Studio https://bootstrapexamples.com/@anonymous/bootstrap-user-profile !-->

            <div class="container">
                <div class="card  shadow-sm" style="max-width: 540px; margin: 0 auto;">
                    <div class="row g-0">
                        <div class="col-md-4 p-2 text-center ">
                            <a href="index.php?module=studio&route=detail&id=<?= $studio->getIdStudio() ?>">

                                <img src="<?= e($src) ?>" alt="logo de <?= e($studio->getNomStudio()) ?>" width="75" height="75"  class="img-fluid h-75 w-75  border ">
                            </a>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">

                                <h5 class="card-title d-flex justify-content-between align-items-center">

                                    <a href="index.php?module=studio&route=detail&id=<?= $studio->getIdStudio() ?>"><?=e($studio->getNomStudio())?></a>
                                    <!--
                                     <button class="btn btn-sm btn-outline-primary">
                                         <i class="fas fa-edit"></i> Edit
                                     </button>
                                     La propre partie pour le studio !-->
                                </h5>
                                <!-- quelqune chouine parceuqe faut pas le mettre donc je lai mis en commentaire pour le momen -->
                                <!--                                    <div class="border-top pt-2">-->
                                <!--                                        <div class="row text-center">-->
                                <!--                                            <div class="col">-->
                                <!--                                                <h6>Jeux Posté </h6>-->
                                <!--                                                <strong>123</strong>-->
                                <!--                                            </div>-->
                                <!--                                            <div class="col border-start">-->
                                <!--                                                <h6>Abonnées</h6>-->
                                <!--                                                <strong>--><?php //=e($studio->getNbAbonne())?><!--</strong>-->
                                <!--                                            </div>-->
                                <!--                                        </div>-->
                                <!--                                    </div>-->
                                <!--                                </div>-->
                                <!--                            </div>-->
                                <!--                        </div>-->
                                <!--                        <div class="card-footer bg-white">-->
                                <!--                            <div class="d-flex justify-content-around">-->
                                <!--                                <button class="btn btn-link text-decoration-none">-->
                                <!--                                    <i class="fas fa-user-plus"></i> S'Abonner +-->
                                <!--                                </button>-->
                                <!--                            </div>-->
                                <!--                        </div>-->
                            </div>
                        </div>

                        <?php } ?>


                        <?php
                        }
                        ?>
        </ul>
        <?php
    }
}
?>