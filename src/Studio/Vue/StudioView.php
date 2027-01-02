<?php
require_once __DIR__ . '/../Model/Studio.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class StudioView extends Vue
{

    public function afficherListe(array $studio, array $contexte): void{
        $this->debutContenu();
        foreach($studio as $s){
            ?>
            <ul>
            <li><a href="index.php?module=studio&amp;route=detail&amp;id=<?=  $s->getIdStudio() ?>"><?= e($s->getNomStudio()) ?></a></li>
            </ul>
            <?php
        }
        if (!empty($contexte['droits']['ajouterStudio'])) {
        ?>
        <a href="index.php?module=studio&amp;route=creerStudio">CreerStudio</a>
        <?php
        }
        $this->afficherPage('creation studio', $contexte);
    }

    public function afficherFormulaireCreationStudio() : void{
        $this->debutContenu();
        ?>
        <div class="jumbotron">
            <h1>Création Studio</h1>


        <form action="index.php?module=studio&route=creerStudio" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <label for="nom_studio">Nom</label>
            <input type="text" id="nom_studio" name="nom_studio" required>
            <br>
            <label for="logo">logo</label>
            <input type ="file"  name="logo" accept="image/png,image/jpeg,image/svg+xml" required><br>
            <label for="description_studio">Description du studio</label><br>
            <textarea name="description_studio" id="description_studio" rows="5" cols="40" required placeholder="Decrire le studio"></textarea><br>
            <button type="submit">Envoyer</button>
        </form>
        <p><a class="btn btn-primary btn-lg" href="index.php?module=studio&route=liste" role="button">Learn more</a></p>
        </div>
        <?php
        $this->afficherPage('creation studio');
    }

    public function afficherDetail(?Studio $studio , array $jeux): void{
        $this->debutContenu();
        if($studio == null){
            ?>
            <p>Erreur en affichant le detail du studio</p>
            <?php
        }else{
            $logo = $studio->getLogoStudio();
            $envoye = preg_match('~\Alogo_Studio/[a-f0-9]{32}\.(png|jpg|svg)\z~',$logo) === 1;
            $existe = $envoye && is_file(__DIR__ . '/../../../data/' . $logo);
            ?>
            <div class="containerStudio">

            <div class="titreStudio">
                <h1><?=e($studio->getNomStudio())?></h1>
            </div>
                <?php
                if ($existe) {
                    $src = '../data/' . $logo;
                    ?>
                    <div class="logo">

                            <a class="thumbnail">
                                <img src="<?=  e($src)  ?>" alt="logo de <?=  e($studio->getNomStudio())  ?>" width="180">
                            </a>


                    </div>
                    <?php
                } else { ?>
                    <p>Logo indisponible</p>
                    <?php
                }
                ?>
                <div class="description">
                    <h2>Description du studio : <br><?=$studio->getDescriptionStudio()?></h2><br>
                </div>
                <div class="nbAbonne">
                <h2>nb Abonnée  : <?=$studio->getNbAbonne()?></h2>
                </div>
            <?php

            self::afficherRelationStudioJeux($jeux);

            ?>
            </div>

            <?php
        }
        $this->afficherPage('detail studio');
    }


    public function afficherRelationStudioJeux(array $jeux) {//comme c'est appeler dans la methode details bah pas de debutContenue https://getbootstrap.com/docs/4.6/utilities/spacing/
        //https://getbootstrap.com/docs/4.6/components/carousel/#via-javascript
        ?>
        <div class="titreListeJeu">
            <h2>Jeux</h2>
        </div>

        <?php if (!empty($jeux)) {//si ya pas de jeu bah pas de carrousel ?>
            <div id="carouselJeux" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $groupesJeux = array_chunk($jeux, 4);//https://www.w3schools.com/php/func_array_chunk.asp c un tableau qui ducoup contient mon tableau de jeux mais qui la decouper en plusieurs tableaux avec 4 element qu'il contientt
                    foreach ($groupesJeux as $groupe) {
                        $index = array_search($groupe, $groupesJeux);//https://www.w3schools.com/php/func_array_search.asp  recup l'index de groupe dans groupesJeux
                        $compteur = $index +1;
                        $classeActive = "";// pour le carrousel bootstrap a besoins que le premier element ait active comme classe donc si le groupe la est le premier elements j'joute active comme classe mais une suel fois ducoup
                        if ($index === 0) {//si c le premier
                            $classeActive = "active";
                        }

                        ?>
                        <div class="carousel-item <?= $classeActive?>">
                            <div class="row justify-content-center">
                                <?php foreach ($groupe as $jeu) { ?>
                                    <div class="col-3">
                                        <div class="Jeu mx-1 my-1 p-3">
                                            <a href="index.php?module=jeux&route=detail&id_jeux=<?= $jeu->getId() ?>">
                                                <b><?= e($jeu->getNom_jeux()) ?></b>
                                            </a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="carousel-caption d-none d-md-block " id="pasdefond">
                                <h5><?= $compteur?> sur <?= count($groupesJeux) ?></h5>
                            </div>
                        </div>

                    <?php
                    }
                    ?>
                </div>
                <?php if (count($groupesJeux) > 1) { ?>

                    <a class="carousel-control-prev" href="#carouselJeux" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Precedent</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselJeux" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Suivant</span>
                    </a>

                <?php } ?>

            </div>
        <?php } else { ?>
            <p>Aucun jeu developper</p>
        <?php }
    }

}