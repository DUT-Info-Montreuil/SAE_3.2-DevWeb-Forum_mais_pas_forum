<?php
require_once __DIR__ . '/../Model/Message.php';
require_once __DIR__ . '/../Model/MessageRepository.php';
require_once __DIR__ . '/../../Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Vue.php';

class MessageVue extends Vue
{
    private UtilisateurRepository $utilisateurRepository;
    private MessageRepository $messageRepository;
    public function __construct() {
        $this->utilisateurRepository = new UtilisateurRepository();
        $this->messageRepository = new MessageRepository();
    }


    public function afficherToutLesMessages(array $listeMessage,Discussion $discussion)
    {
        ?>
        <div class="boite-message">
            <?php
            foreach ($listeMessage as $m){
                $contenue = $m->getContenueMessage();
                $nomCreateur = $this->utilisateurRepository->findById($m->getIdCreateur())->getNom();
                $date = $m->getDateMessage();
                ?>
                <div class="message">

                    <div class="entete-message">
                        <div class="pdp-message"><!-- pour quand on aura des photo de profile-->
                            <i class="bi bi-person"></i><!-- en attendant-->
                        </div>

                        <div>
                            <h4 class="nom-createur"><?= e($nomCreateur)?></h4>
                            <small class="date-message"><?= e($date)?></small>
                        </div>
                    </div>

                    <div class="contenu-message">
                        <p class="texte-message"><?= e($contenue)?></p>
                    </div>

                </div>
                <?php


//                if ($m->getIdCreateur() === $_SESSION['id_utilisateur']) {
//                    ?>
<!--                    <div class="message-Adroite">-->
<!--                        --><?php
//                        $this->afficherMessageUtilisateur($m);
//                        ?>
<!--                    </div>-->
<!--                    --><?php
//                }else {
//                    ?>
<!--                    <div class="message-Agauche">-->
<!--                        --><?php
//                        $this->afficherMessageUtilisateur($m);
//                        ?>
<!--                    </div>-->
<!--                    --><?php
//                }
            }
            ?>
            <div class="barreEnvoieDeMessage">
                <?php
                $this->creerMessage($discussion->getIdDiscussion());
                ?>

            </div>
        </div>
        <?php
    }
    public function afficherMessageUtilisateur(Message $m)
    {
        $contenue = $m->getContenueMessage();
        $nomCreateur = $this->utilisateurRepository->findById($m->getIdCreateur())->getNom();
        $date = $m->getDateMessage();
        //plus tard ajouter l'affichage du logo de l'utilisateur
        ?>
        <div class="contenu-message">
            <h2 class="nom-createur"><?= e($nomCreateur)?></h2>
            <p class="texte-message"><?= e($contenue)?></p>
            <small class="date-message"><?= e($date)?></small>
        </div>
        <?php
    }

    public function creerMessage(int $id_disc){
        ?>

        <form action="index.php?module=message&route=creerMessage" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <input type="hidden" name="id_disc" value="<?= $id_disc ?>">
            <input type="hidden" name="id_createur" value="<?= $_SESSION['id_utilisateur'] ?>">

            <div class="input-group mb-3">
                <div class="input-group-prepend"><!-- prepend pour au debut-->
                    <span class="input-group-text badge-info" id="basic-addon1">Message</span>
                </div>
                <input type="text" class="form-control" name="contenue" placeholder="entrer un message" aria-label="entrer un message" aria-describedby="basic-addon1" required>
                <div class="input-group-append"><!-- append pour a la fin-->
                    <button type="submit" class="btn badge-pill btn-primary"><i class="bi bi-send"></i>  Envoyer</button>
                </div>

            </div>
        </form>
        <?php
    }

}
