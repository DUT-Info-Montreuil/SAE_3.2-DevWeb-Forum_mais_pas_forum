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
                    <h2>Description du studio :<?=$studio->getDescriptionStudio()?></h2><br>
                    <p>test</p>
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

    public function afficherRelationStudioJeux(array $jeux){//comme c'est appeler dans la methode details bah pas de debutContenue https://getbootstrap.com/docs/4.6/utilities/spacing/
        //https://getbootstrap.com/docs/4.6/components/carousel/#via-javascript
        ?>
            <div class="titreListeJeu">
        <h2>Jeux</h2>
            </div>
        <div class="Jeux " data-spy="scroll">
            <div class="row row-cols-5">
        <?php

        foreach ($jeux as $jeu) {
            ?>
                <div class="Jeu mx-1 my-1 p-3 ">
                    <a href="index.php?module=jeux&route=detail&id_jeux=<?= $jeu->getId() ?>"><?=e($jeu->getNom_jeux())?></a>
                </div>

            <?php
        }
        ?>
            </div>
        </div>
        <?php
    }

}