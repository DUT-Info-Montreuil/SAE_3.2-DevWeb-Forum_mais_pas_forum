<?php
require_once __DIR__ . '/../Model/Discussion.php';
require_once __DIR__ . '/../Model/DiscussionRepository.php';
require_once __DIR__ . '/../../Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class DiscussionVue extends Vue
{
    private UtilisateurRepository $utilisateurRepository;
    private DiscussionRepository $discussionRepository;
    public function __construct() {
        $this->utilisateurRepository = new UtilisateurRepository();
        $this->discussionRepository = new DiscussionRepository();
    }

    public function afficherInfoDiscussion(int $id_jeux,array $listeDiscussionDuJeu) {
        //pas de debut car c appeler dans jeux
        ?>
        <div class="boite-pourDiscussion">
            <div id="partieCreationDiscussion">
                <button type="button" id="creer-discussion" class="badge badge-subtle theme-primary" >Creer une discussion</button>
                <div id="formulaire-discussion" style="display: none;">
                    <?php $this->afficherFormulaireAjout($id_jeux); ?>
                </div>

            </div>

            <div class="row row-cols-1 row-cols-md-2">

            <?php
            foreach ($listeDiscussionDuJeu as $d) {
                $idCreateur = $d->getIdCreateur();
                 $utilisateur=$this->utilisateurRepository->findById($idCreateur);
                 if ($utilisateur === null){
                     $nomUtilisateur = 'pas trouvé';//ptetre qu'il est supprimés
                 }
                 else {
                     $nomUtilisateur = e($utilisateur->getNom());
                 }
                ?>
                <div class="col">
                    <article class="card h-100 ">
                        <h2 class="card-title "><?= e($d->getTitre()) ?></h2><br>
                        <p class="card-text "><?= $nomUtilisateur ?></p>
                        <a href="index.php?module=discussion&route=detailDiscussion&id_disc=<?= $d->getIdDiscussion() ?>" class="badge badge-subtle theme-primary" >Entrer dans la discussion</a>

                        <?php
                        if ($idCreateur === $_SESSION['id_utilisateur']) {
                            $idDiscussion = $d->getIdDiscussion();
                            $this->boutonSuppression($idDiscussion);
                        }?>
                   </article>
                </div>
            <?php
            }
            ?>
        </div>
        <?php

    }

    public function detailDiscussion(int $id_disc) {
        // l'id de la discussion est passé depuis le routeur
        $this->debutContenu();
        $discussion = $this->discussionRepository->findById($id_disc);

        ?>
            <div > <!-- mini entete pour la discussion-->
                <article class="card h-100 ">
                    <h2 class="card-title "><?= e($discussion->getTitre()) ?></h2><br>
                    <!-- voir quoi ajouter ,par exemple nb de message total , liste des participants -->

                </article>
            </div>

        <!--partie qui affichera tout les messages ,je peux m'occuper du css si vous voulez ,mais faut que le code sois clair quand meme -->

        <div>
            <article class="card h-100 ">
                <p>Test</p>
            </article>
        </div>
        <?php
        $texte = "fils de discussion n° ". e($id_disc) ;
        $this->afficherPage($texte);

    }


    public function afficherFormulaireAjout(int $id_jeux) {
        ?>
        <form action="index.php?module=discussion&route=creerDiscussion" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <input type="hidden" name="id_jeux" value="<?= $id_jeux ?>">
            <label for="titre">Nom</label>
            <input type="text" id="titre" name="titre" required>
            <br>
            <button type="submit" class="badge badge-subtle theme-primary">Creer</button>
        </form>

        <?php
    }

    public function boutonSuppression(int $idDiscussion) {
        ?>
            <form method="post" action="index.php?module=discussion&route=supprimerDiscussion"><br>
                 <input type="hidden" name="id_disc" value="<?=  $idDiscussion ?>">
                 <input type="hidden" name="jeton" value="<?=  e($_SESSION["jeton"]) ?>">
                 <button type="submit" class="badge theme-warning">Supprimer</button>
            </form>

            <?php
    }
}