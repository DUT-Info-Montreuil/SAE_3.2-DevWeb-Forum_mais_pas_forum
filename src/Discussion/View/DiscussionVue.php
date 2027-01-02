<?php
require_once __DIR__ . '/../Model/Discussion.php';
require_once __DIR__ . '/../Model/DiscussionRepository.php';
require_once __DIR__ . '/../../Message/Controller/MessageController.php';
require_once __DIR__ . '/../../Message/Model/MessageRepository.php';
require_once __DIR__ . '/../../Message/View/MessageVue.php';
require_once __DIR__ . '/../../Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../../Jeux/Model/JeuxRepository.php';

require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class DiscussionVue extends Vue
{
    private UtilisateurRepository $utilisateurRepository;
    private DiscussionRepository $discussionRepository;
    public MessageController $messageController;
    public JeuxRepository $jeuxRepository;
    public function __construct() {
        $this->utilisateurRepository = new UtilisateurRepository();
        $this->discussionRepository = new DiscussionRepository();
        $this->messageController = new MessageController(new MessageRepository(),new MessageVue(),$this->utilisateurRepository);
        $this->jeuxRepository = new JeuxRepository();
    }

    public function afficherInfoDiscussion(int $id_jeux,array $listeDiscussionDuJeu , array $contexte) {
        //pas de debut car c appeler dans jeux
        ?>

        <div class="boite-pourDiscussion">
            <h1 id="titre">Discussion</h1>
            <div id="partieCreationDiscussion">
                <button id="creer-discussion" type="button" class="btn badge-pill btn-primary" >Creer une discussion</span></button>
                <div id="formulaire-discussion" style="display: none;">
                    <?php $this->afficherFormulaireAjout($id_jeux); ?>
                </div>

            </div>
            <h1 id="titre">Les fils de discussion</h1>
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
                    <div class="col padding10px">
                        <article class="cardDiscussion h-100 ">
                            <h1 class="card-title padding10px"><?= e($d->getTitre()) ?></h1>
                            <h2 class="card-title padding10px"><?= $nomUtilisateur ?></h2>
                            <h6 class="card-subtitle mb-2 text-muted padding10px">Nom Createur</h6>
                            <div id="cote-a-cote">
                                <a href="index.php?module=discussion&route=detailDiscussion&id_disc=<?= $d->getIdDiscussion() ?>" class="btn badge-pill btn-primary" >Entrer dans la discussion</a>
                                <?php
                                if ($contexte['droits']['supprimerDiscussion']) {
                                    $idDiscussion = $d->getIdDiscussion();
                                    $this->boutonSuppression($idDiscussion);
                                }?></div>
                        </article>
                    </div>

                    <?php
                }
                ?>
            </div>
        </div>
        <?php

    }

    public function detailDiscussion(int $id_disc,int $id_jeux) {
        // l'id de la discussion est passé depuis le routeur
        $discussion = $this->discussionRepository->findById($id_disc);
        $nom_jeux = $this->jeuxRepository->findById($id_jeux)->getNom_jeux();
        $image_jeu = $this->jeuxRepository->findById($id_jeux)->getLogo();
        $desc_jeu =  $this->jeuxRepository->findById($id_jeux)->getDescription();
        $src = '../data/' . $image_jeu;
        if ($discussion === null) {
            return;
        }
        $this->debutContenu();
        ?>
        <div class="boite-pourDiscussion">
            <div class="rappel-jeux">

                <div class="rappel-jeux-titre">
                    <h2 id="">Nom du jeu : <?= e($nom_jeux) ?></h2><!-- faire un id pour le titre-->
                </div>
                <div class="rappel-jeux-contenu">
                    <div class="rappel-jeux-image">
                        <img src=" <?= e($src) ?>" alt="logo de <?= e($nom_jeux) ?>">
                    </div>
                    <div class="rappel-jeux-desc">
                        <p><?= e($desc_jeu) ?></p>
                    </div>
                </div>
                <div class="rappel-jeux-discussion">
                    <h3><?= e($discussion->getTitre()) ?></h3>
                </div>
                <!-- voir quoi ajouter ,par exemple nb de message total , liste des participants -->
            </div>
        <?php
        $this->messageController->afficherLesMessages($id_disc);
        ?>
        </div>
        <a href="index.php?module=jeux&route=detail&id_jeux=<?= $id_jeux ?>" class="btn badge-pill btn-danger" >Retour</a>
        <?php
        $texte = "fils de discussion n° ".e($id_disc)." nom jeux : ".e($nom_jeux) ;
        $this->afficherPage($texte);
    }


    public function afficherFormulaireAjout(int $id_jeux) {
        ?>
        <form action="index.php?module=discussion&route=creerDiscussion" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <input type="hidden" name="id_jeux" value="<?= $id_jeux ?>">
            <label for="titre"><span class="badge badge-info">Titre</span></label>
            <input type="text" id="titre" name="titre" required>
            <br>
            <button type="submit" class="btn badge-pill btn-primary">Creer</button>
        </form>

        <?php
    }

    public function boutonSuppression(int $idDiscussion) {
        ?>
        <form method="post" action="index.php?module=discussion&route=supprimerDiscussion">
            <input type="hidden" name="id_disc" value="<?=  $idDiscussion ?>">
            <input type="hidden" name="jeton" value="<?=  e($_SESSION["jeton"]) ?>">
            <button type="submit" class="btn badge-pill btn-danger">Supprimer</button>
        </form>

        <?php
    }
}
