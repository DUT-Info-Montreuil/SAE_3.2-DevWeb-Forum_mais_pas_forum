<?php

class DiscussionController {

    private DiscussionRepository $discussionRepository;
    private DiscussionVue $vue;
    private UtilisateurRepository $utilisateurRepository;


    public function __construct( DiscussionRepository $discussionRepository,  DiscussionVue $vue ,UtilisateurRepository $utilisateurRepository)
    {
        $this ->discussionRepository = $discussionRepository;
        $this ->vue = $vue;
        $this->utilisateurRepository = $utilisateurRepository;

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

    public function creerDiscussion(): void{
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

        $titre = trim($_POST['titre'] ?? '');
        $id_createur = $_SESSION['id_utilisateur'] ?? null;
        $id_jeux = filter_input(INPUT_POST, 'id_jeux', FILTER_VALIDATE_INT);
        if ( $titre === null || $titre === '' || $id_createur === null|| $id_createur === '' || $id_jeux === null|| $id_jeux === ''){
            http_response_code(400);
            echo 'Données du formulaire incorrectes';
            return;
        }

        $discussion = new Discussion(0,$id_createur,$titre,$id_jeux);
        $this->discussionRepository->creerDiscussion($discussion);
        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);
        exit;
    }

    public function supprimerDiscussion(int $idDiscussion){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            exit;
        }

        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }

        if ($idDiscussion === false || $idDiscussion === null || $idDiscussion <= 0) {
            http_response_code(400);
            exit;
        }
         $id_jeux=$this->discussionRepository->supprimerDiscussion($idDiscussion);

        header('Location: index.php?module=jeux&route=detail&id_jeux='.$id_jeux);
        exit;

    }
    public function afficherDetailDiscussion(int $idDiscussion) {
        $id_jeux=$this->discussionRepository->findById($idDiscussion)->getIdJeux();
        $this->vue->detailDiscussion($idDiscussion,$id_jeux);
    }




}
