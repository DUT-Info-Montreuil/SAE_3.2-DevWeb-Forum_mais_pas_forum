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
                if ($m->getIdCreateur() === $_SESSION['id_utilisateur']) {
                    ?>
                    <div class="message-Adroite">
                        <?php
                        $this->afficherMessageUtilisateur($m);
                        ?>
                    </div>
                    <?php
                }else {
                    ?>
                    <div class="message-Agauche">
                        <?php
                        $this->afficherMessageUtilisateur($m);
                        ?>
                    </div>
                    <?php
                }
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
        <div>

            <h2><?= $nomCreateur?></h2><br>
            <p><?= $contenue?></p>
            <h3><?= e($date)?></h3>

        </div>
        <?php
    }

    public function creerMessage(int $id_disc){
        ?>
        <form action="index.php?module=message&route=creerMessage" method="post" enctype="multipart/form-data">
            <input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
            <input type="hidden" name="id_disc" value="<?= $id_disc ?>">
            <input type="hidden" name="id_createur" value="<?= $_SESSION['id_utilisateur'] ?>">
            <label for="contenue"><span class="badge badge-info">Message :</span></label>
            <input type="text" id="contenue" name="contenue" required>
            <br>
            <button type="submit" class="btn badge-pill btn-primary">Envoyer</button>
        </form>
        <?php
    }

}
