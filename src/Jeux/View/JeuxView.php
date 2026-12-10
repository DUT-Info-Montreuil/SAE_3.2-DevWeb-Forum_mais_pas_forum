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
    public function afficherDetail(?Jeux $jeux, array $studios, array $extension , array $avis , array $contexte ,array $discussions): void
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
                <td  class="table-active"><?= e($jeux->getConfig_minimal()) ?></td>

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

        <!-- Version tableau rouge degeulasse !-->
            <br>
            <div class="container text-center ">
                <div class="row ">

                    <div class="col-4 "style="border:1px solid red;">
                    <p>Intitulé du jeux</p>
                    </div>


                    <div class="col-4"style="border:1px solid red;">
                        <p><?= e($jeux->getNom_jeux()) ?></p>
                    </div>

                </div>
                <div class="row">
                    <div class="col-4"style="border:1px solid red;">
                        <p>Configuration Minimal</p>
                    </div>


                    <div class="col-4"style="border:1px solid red;">
                        <p><?= e($jeux->getConfig_minimal()) ?></p>
                    </div>

                </div>
                    <div class="row">

                    <div class="col-4"style="border:1px solid red;">
                        <p>Configuration Requise</p>
                    </div>

                        <div class="col-4"style="border:1px solid red;">
                            <p><?= e($jeux->getConfig_requise()) ?></p>
                        </div>


                    </div>
            </div>
    <br>

        <!-- JAI BESOIN DE CSS COMMET ON LE INIATILISE  !-->
    <div class="accordion accordion-flush w-50 mt-5 dark" id="accordionFlushExample" >
        <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                Descriptif du jeux
            </button>
        </h2>
        <div id="flush-collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                <p><?= e($jeux->getDescription()) ?></p>
            </div>
        </div>
    </div>
    </div>

    <br>
    <!--    <div class="container text-center p-4 border rounded-4 ">-->
    <!--        <div class="row">-->
    <!--            <div class="col-4"style="border:1px solid red;">-->
    <!--                <p>Description du jeux</p>-->
    <!--            </div>-->
    <!---->
    <!--            <div class="col-4"style="border:1px solid red;">-->
    <!--                <p>--><?php //= e($jeux->getDescription()) ?><!--</p>-->
    <!--            </div>-->
    <!---->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->




           <?php if ($existe) {
                $src = '../data/' . $logo;
                ?>

               <div class="container mt-4">
                   <div class="position-absolute top-0 end-0 m-5 card rounded-4 shadow p-3" >


                <img src="<?=  e($src)  ?>" alt="logo de <?=  e($jeux->getNom_jeux())  ?>" width="180" class="rounded-2">

                       <div class="container text-center ">
                           <div class="row ">

                               <div class="col-5 "style="border:1px solid red;">
                                   <p>Moyenne note </p>
                                   <p>Teste </p>
                               </div>


                               <div class="col-4"style="border:1px solid red;">
                                   <p>Nombre d'avis</p>
                                   <p><?= count($avis) ?></p>
                               </div>

                           </div>
                   </div>
                   </div>
            </div>
            </div>
                       <?php } else { ?>
               <p>Logo indisponible</p>
            <?php } ?>



        <!-- Profile Studio https://bootstrapexamples.com/@anonymous/bootstrap-user-profile !-->

        <div class="container">
            <div class="card  shadow-sm" style="max-width: 540px; margin: 0 auto;">
                <div class="row g-0">
                    <div class="col-md-4 p-2 text-center ">
                        <img src="https://randomuser.me/api/portraits/men/64.jpg" class="rounded-circle img-thumbnail" alt="Profile Picture">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">

                            <h5 class="card-title d-flex justify-content-between align-items-center">
                                John Doe
                                <!--
                                 <button class="btn btn-sm btn-outline-primary">
                                     <i class="fas fa-edit"></i> Edit
                                 </button>
                                 La propre partie pour le studio !-->
                            </h5>
                            <p class="card-text">
                            <p>Description : </p>
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> FFJQFDSDQJJDSQHSQDJQKJDSQSJDQDSQSDQSDQSDQSD
                            </small>
                            </p>
                            <div class="border-top pt-2">
                                <div class="row text-center">
                                    <div class="col">
                                        <h6>Jeux Posté </h6>
                                        <strong>123</strong>
                                    </div>
                                    <div class="col border-start">
                                        <h6>Abonnées</h6>
                                        <strong>567</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-around">
                        <button class="btn btn-link text-decoration-none">
                            <i class="fas fa-user-plus"></i> S'Abonner +
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">
        <?php
        self::afficherRelationStudioJeux($studios);
        ?>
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
                <button type="submit">Supprimer</button></form>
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

            <details>
                <summary>Donné Un avis</summary>

                <form method='post' action='index.php?module=jeux&route=donner_avis'>
                    <input type='hidden' name='id_jeux' value='<?= e($jeux->getId()) ?>'>
                    <input type='hidden' name="jeton" value='<?= e(Csrf::jeton()) ?>'>

                    <label>Noter le jeu* </label><br>




                    <div>
                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                            <label>
                                <input type="radio" name="note" value="<?= $i ?>" required>
                                <?= $i ?>
                            </label>
                        <?php } ?>
                    </div>

                    <label>Mettre un Commentaire : </label><br><br>
                    <textarea rows='10' cols='40' name='description_avis' placeholder='Vous pouvez ajouter qu’un seul avis ! Modifier et supprimer est possible aussi'></textarea><br>

                    <button type='submit'>Envoyer</button>
                </form>
            </details>

        <?php } else { ?>

            <?php foreach ($avis as $a) { ?>

                <?php if ($a['id_utilisateur'] === $idUtilisateurConnecte) { ?>
                    <h3> Votre comentaire </h3>
                    <dt>Utilisateur : <?= e($a['nom_utilisateur']) ?></dt>
                    <dd>Note attribuée : <?= e($a['note']) ?> /5</dd>
                    <dd>Commentaire : <?= e($a['description_avis']) ?></dd>

                    <details>
                        <summary>Modifier l'avis</summary>
                        <form method="post" action="index.php?module=jeux&route=modifier_avis">
                            <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                            <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">
                            <label>Modifier la note* :</label><br>
                            <div>
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <label>
                                        <input type="radio" name="note" value="<?= $i ?>" <?= $a['note'] == $i ? 'checked' : '' ?>  required>
                                        <?= $i ?>
                                    </label>
                                <?php } ?>
                            </div>

                            <label>Modifier mon commentaire :</label><br>

                            <textarea rows='10' cols='40' name="description_avis" required placeholder="Cliquer sur Modifier mon avis pour confirmer sa modification"><?= e($a['description_avis']) ?></textarea><br>
                            <button type="submit">Modifier mon avis</button>
                        </form>
                        <form method="post" action="index.php?module=jeux&route=supprimer_avis">
                            <input type="hidden" name="id_jeux" value="<?= e($jeux->getId()) ?>">
                            <input type="hidden" name="jeton" value="<?= e(Csrf::jeton()) ?>">
                            <button type="submit">Supprimer mon commentaire</button>
                        </form>
                    </details>
                <?php } ?>
            <?php } ?>
        <?php } ?>

        <p>Nombre d'avis : <?= count($avis) ?></p>

        <details>
            <summary>Le restes des commentaires/avis</summary>

            <?php foreach ($avis as $a) { ?>
                <dl>
                    <dt>Utilisateur : <?= e($a['nom_utilisateur']) ?></dt>
                    <dd>Note attribuée : <?= e($a['note']) ?> /5</dd>
                    <dd>Commentaire : <?= e($a['description_avis']) ?></dd>
                </dl>
            <?php } ?>


            </form>

        </details>

        <?php
        //partie des discussions
        $this->discussionVue->afficherInfoDiscussion($jeux->getId(), $discussions);
        ?>

        <a href="index.php?module=jeux">Retour</a>



    <?php } ?>
        <?php
    $this->afficherPage("Afficher Details");
    }

    public function afficherFormulaireAjout(array $studios , array $contexte): void{
        $this->debutContenu();
        ?>
        <form  id="formulaire-jeux" method="post" action="index.php?module=jeux&route=ajouter" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">

            <label for="nom_jeux">Nom</label>
            <input type ="text" required name="nom_jeux"><br>
            <label for="id_studio"> Studio développeur du jeu</label>
            <div class="btn-group">
                <button class="btn btn-default btn-xs dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Extra small button <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">

            <?php
            foreach ($studios as $studio){ $studios?>


                    <div>
                <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>"  value="<?= $studio->getIdStudio() ?>">
                <label for="studio<?= $studio->getIdStudio() ?>">
                    <?= e($studio->getNomStudio()) ?>
                </label>
                    </div>
            <?php }
            ?>
                </ul>
            </div>
            <p id="erreur-studio" role="alert"></p>
            <br>
            <label for="logo">logo</label>
            <input type ="file"  name="logo" accept="image/png,image/jpeg,image/svg+xml" required><br>
            <label for="configuration_minimal">configuration minimal</label>
            <input type ="text" required  name="configuration_minimal"><br>
            <label for="configuration_requise">configuration requise</label>
            <input type ="text" required name="configuration_requise"><br>
            <textarea name="description_jeux" rows="5" cols="40" required placeholder="Description du jeu"></textarea><br>
            <button type="Submit"> Ajouter </button>
            <a href="index.php?module=jeux">Retour</a>
        </form>

        <?php
        if (!empty($contexte['droits']['ajouter'])){
            ?>

            <a href="index.php?module=jeux&route=formulaire_ajout">Ajouter</a>
            <?php
        }
        $this->afficherPage("Formulaire d'ajout");

    }


    public function afficherFormulaireModification(Jeux $j , array $studios , array $studioavantmodification): void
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
                    <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>"  checked value="<?= $studio->getIdStudio() ?> ">
                    <label for="studio<?= $studio->getIdStudio() ?>">
                        <?= e($studio->getNomStudio()) ?>

                    </label>
                   <?php }else{?>
                            <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>"   value="<?= $studio->getIdStudio() ?> ">
                    <label for="studio<?= $studio->getIdStudio() ?>">
                        <?= e($studio->getNomStudio()) ?>
                    </label>
                    <?php

                   } ?>

                </div>
            <?php }
            ?>

            <br>
            <label for="logo">Logo</label>
            <input type ="file"  name="logo" accept="image/png,image/jpeg,image/svg+xml"><br>

            <label for="logoactuelle">Logo actuelle</label><br>
            <img src="../data/ <?= e($j->getLogo(), ENT_QUOTES, 'UTF-8')  ?>" width="150"><br>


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
            <div class="container d-flex align-items-center gap-2">
                <a href="index.php?module=studio&route=detail&id=<?= $studio->getIdStudio() ?>">
                <img src="<?= e($src) ?>" alt="Logo" width="80" class="rounded-5" ></a>
                <?php } ?>
                <a href="index.php?module=studio&route=detail&id=<?= $studio->getIdStudio() ?>"><?=e($studio->getNomStudio())?></a>
            </div>

            <?php
        }
        ?>
        </ul>
        <?php
    }





}
?>
