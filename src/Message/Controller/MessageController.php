<?php

require_once __DIR__ . '/../../Discussion/Model/DiscussionRepository.php';
class MessageController
{

    private MessageRepository $messageRepository;
    private MessageVue $vue;
    private UtilisateurRepository $utilisateurRepository;
    private DiscussionRepository $discussionRepository;


    public function __construct(MessageRepository $messageRepository, MessageVue $vue, UtilisateurRepository $utilisateurRepository)
    {
        $this->messageRepository = $messageRepository;
        $this->vue = $vue;
        $this->utilisateurRepository = $utilisateurRepository;
        $this->discussionRepository = new DiscussionRepository();

    }

    private function getUtilisateurConnecteRole(): int{
        $idUtilisateur = $_SESSION['id_utilisateur'] ?? null;
        if ($idUtilisateur === null) {
            return 0;// 0 dans autorisation retourne false
        }
        $u = $this->utilisateurRepository->findById((int) $idUtilisateur);
        if ($u === null) {
            return 0;
        }
        return $u->getRole();
    }

    public function creerMessage(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
        if (!Csrf::verifier($_POST["jeton"] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }
        if (!Autorisations::peut(self::getUtilisateurConnecteRole(), 'discussion', 'creerDiscussion')) {
            http_response_code(403);
            die( 'pas les droits');
        }

        $contenue = trim($_POST['contenue'] ?? '');
        $id_createur = $_SESSION['id_utilisateur'] ?? null;
        $id_disc = filter_input(INPUT_POST, 'id_disc', FILTER_VALIDATE_INT);
        if ( $contenue === null || $contenue === '' || $id_createur === null|| $id_createur === '' || $id_disc === null|| $id_disc === ''){
            http_response_code(400);
            echo 'Données du formulaire incorrectes';
            return;
        }

        $message = new Message(0,$id_createur,$contenue,$id_disc,'');
        $this->messageRepository->creerMessage($message);
        header('Location: index.php?module=discussion&route=detailDiscussion&id_disc=' . $id_disc);
        exit;
    }

    public function afficherLesMessages($idDiscussion) {
        $discussion = $this->discussionRepository->findById($idDiscussion);
        $liste =$this->messageRepository->findAllMessageEnFonctionDelaDiscussion($idDiscussion);
        $this->vue->afficherToutLesMessages($liste,$discussion);
    }

}
