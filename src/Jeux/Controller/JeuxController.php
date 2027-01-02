<?php
class JeuxController{
    private JeuxRepository  $jeuxRepository;
    private JeuxView $jeuxView;
    private StudioRepository $studioRepository;// pour recup la liste des studios
    private UtilisateurRepository $utilisateurRepository;
    private DiscussionRepository $discussionRepository;


public function __construct($jeuxRepository , $jeuxView ,$studioRepository , UtilisateurRepository $utilisateurRepository ,DiscussionRepository  $discussionRepository){
    $this->jeuxRepository = $jeuxRepository;
    $this->jeuxView = $jeuxView;
    $this->studioRepository = $studioRepository;
    $this->utilisateurRepository = $utilisateurRepository;
    $this->discussionRepository = $discussionRepository;
}

public function liste(): void{
    $role = $this->getUtilisateurConnecteRole();

    $contexte = ['droits' => ['ajouter' => $role !== 0 && Autorisations::peut($role, 'jeux', 'ajouter'), 'modifier' => $role !== 0 && Autorisations::peut($role, 'jeux', 'modifier'), 'supprimer' => $role !== 0 && Autorisations::peut($role, 'jeux', 'supprimer')
    ]];


    $jeux = $this->jeuxRepository->findAll();
    $this->jeuxView->afficherListe($jeux , $contexte);
}

public function detail(int $id_jeux): void{
    $jeux = $this->jeuxRepository->findById($id_jeux);

    if ($jeux !== null && isset($_SESSION['id_utilisateur'])) {
        $this->jeuxRepository->enregistrerVisite((int) $_SESSION['id_utilisateur'], $id_jeux);
    }

    $studio = $this->jeuxRepository->findStudioByJeux($id_jeux);//recup le studio

    $role = $this->getUtilisateurConnecteRole();
    $contexte = ['droits' => ['modifier' => $role !== 0 && Autorisations::peut($role, 'jeux', 'modifier'), 'supprimer' => $role !== 0 && Autorisations::peut($role, 'jeux', 'supprimer'),'supprimerDiscussion' => $role !== 0 && Autorisations::peut($role, 'discussion', 'supprimer')
    ]];


    $avis = $this->jeuxRepository->resultat_avis($id_jeux);

    $discussions = $this->discussionRepository->findAllDiscussionEnFonctionDuJeu($id_jeux);
    $genres = $this->jeuxRepository->findGenresByJeux($id_jeux);
    $this->jeuxView->afficherDetail($jeux, $studio, [], $avis, $contexte, $discussions, $genres);
}

public function formulaireAjout(): void{
    $role = $this->getUtilisateurConnecteRole();
    $contexte = ['droits' => ['formulaire_ajout' => $role !== 0 && Autorisations::peut($role, 'jeux', 'formulaire_ajout')]];

    if(!$contexte['droits']['formulaire_ajout']){
        http_response_code(403);
        die("Action inderdit");
    }

    $studios = $this->studioRepository->findAll();
    $genres = $this->jeuxRepository->findAllGenres();
    $this->jeuxView->afficherFormulaireAjout($studios , $contexte, $genres);
}

public function formulaireModification($id): void{
    $role = $this->getUtilisateurConnecteRole();
    $contexte = ['droits' => ['formulaire_modification' => $role !== 0 && Autorisations::peut($role, 'jeux', 'formulaire_modification')]];

    if(!$contexte['droits']['formulaire_modification']){
        http_response_code(403);
        die("Action inderdit");
    }

    $monid = $this->jeuxRepository->findById($id);
    $studioavantmodif = $this->jeuxRepository->findStudioByJeux($id);
    $studioid = $this->studioRepository->findAll();
    if($monid !== null){
        $genres = $this->jeuxRepository->findAllGenres();
        $genresDuJeu = array_column($this->jeuxRepository->findGenresByJeux($id), 'id_genre'); // modification seulement

        $this->jeuxView->afficherFormulaireModification($monid , $studioid , $studioavantmodif, $genres, $genresDuJeu);

    }else{
        http_response_code(404);
        exit;
    }
}


public function ajouter(): void{
    if (!Csrf::verifier($_POST['jeton'] ?? null)) {
        http_response_code(403);
        die('Jeton CSRF invalide');
    }
    if($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['nom_jeux'])){
        http_response_code(404);
        exit;
    }

    $role = $this->getUtilisateurConnecteRole();
    $contexte = ['droits' => ['ajouter' => $role !== 0 && Autorisations::peut($role, 'jeux', 'ajouter')]];

    if(!$contexte['droits']['ajouter']){
        http_response_code(403);
        die("Action inderdit");
    }

    $cheminLogo = $this->enregistrerLogo();
    if($cheminLogo === null){
        http_response_code(404);
        exit;
    }

    $id_studios = $_POST['id_studio'] ?? [];
    if (!is_array($id_studios) || count($id_studios) === 0) {//test
        echo 'c pas bon';
    }

    $jeux = new Jeux(0, $_POST['nom_jeux'], $_POST['configuration_minimal'], $_POST['configuration_requise'], $_POST['description_jeux'], $cheminLogo);

    $id_jeux = $this->jeuxRepository->ajouter($jeux);

    $id_genres = array_values(array_unique(array_filter(
        array_map('intval', (array) ($_POST['id_genre'] ?? [])),
        fn($i) => $i > 0
    )));

    $this->jeuxRepository->remplacerGenres($id_jeux, $id_genres);

    foreach ($id_studios as $id_studio) {
        $this->jeuxRepository->relationDevelopper($id_jeux, $id_studio);
    }

    header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);
    exit;
}

    public function modifier(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            exit;
        }

        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }

        $role = $this->getUtilisateurConnecteRole();
        $contexte = ['droits' => ['modifier' => $role !== 0 && Autorisations::peut($role, 'jeux', 'modifier')]];

        if(!$contexte['droits']['modifier']){
            http_response_code(403);
            die("Action inderdit");
        }


        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);

        if ($id_jeux  === false || $id_jeux  === null || $id_jeux  <= 0) {
            http_response_code(404);
            exit;
        }

        $j = $this->jeuxRepository->findById($id_jeux );

        if ($j === null || empty($_POST['nom_jeux'])) {
            http_response_code(404);
            exit;
        }

        $nouveauLogo = $this->enregistrerLogo();

        if ($nouveauLogo === null) {
            $cheminLogo = $j->getLogo();
        } else {
            $cheminLogo = $nouveauLogo;
        }

        $nouveauJeux = new Jeux(
            $id_jeux ,
            $_POST['nom_jeux'],
            $_POST['configuration_minimal'],
            $_POST['configuration_requise'],
            $_POST['description_jeux'],
            $cheminLogo
        );
        try {
            $this->jeuxRepository->modifier($nouveauJeux);
        }catch(Throwable $e){
            if($nouveauLogo !== null){
                $dest = __DIR__ . '/../../../data/' . $nouveauLogo;

            if(is_file($dest)){
                unlink($dest);
            }
            }
       throw $e;
        }

        $id_genres = array_values(array_unique(array_filter(
            array_map('intval', (array) ($_POST['id_genre'] ?? [])),
            fn($i) => $i > 0
        )));

        $this->jeuxRepository->remplacerGenres($id_jeux, $id_genres);

        $id_studios = $_POST['id_studio'] ?? [];
        $this->jeuxRepository->supprimerrelationDevelopper($id_jeux,$id_studios);

        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux );
        exit;
    }

    public function supprimer(): void{
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            exit;
        }

        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }


        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);

        if ($id_jeux === false || $id_jeux === null || $id_jeux <= 0) {
            http_response_code(400);
            exit;
        }

        $role = $this->getUtilisateurConnecteRole();
        $contexte = ['droits' => ['supprimer' => $role !== 0 && Autorisations::peut($role, 'jeux', 'supprimer')]];

        if(!$contexte['droits']['supprimer']){
            http_response_code(403);
            die("Action inderdit");
        }

        $jeux = $this->jeuxRepository->findById($id_jeux);


        if($jeux === null){
            http_response_code(400);
            exit;
        }
        /* Pour la partie extension
        if(!empty($this->departementrepository->findByIut($id))){
            die("Non il reste des departements");
        }
        */
        $this->jeuxRepository->supprimer($id_jeux);
        header('Location: index.php?module=jeux&route=liste');
        exit;
    }

    private function enregistrerLogo(): ?string{
        $fichier = $_FILES['logo'] ?? null;
        if (!is_array($fichier) || !isset($fichier['error'])
            || is_array($fichier['error'])) {
            die('Envoi invalide ou trop volumineux');
        }
        if ($fichier['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            die('Echec du transfert du logo');
        }
        if ($fichier['size'] > 2 * 1024 * 1024) {
            die('Logo trop volumineux');
        }
        $types = [
            'image/png' =>'png', 'image/jpeg' => 'jpg',
            'image/svg+xml' => 'svg'
        ];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        if (!isset($types[$mime])) {
            die('Seuls PNG, JPEG et SVG sont acceptes');
        }
        $nom = bin2hex(random_bytes(16)) . '.' . $types[$mime];
        $chemin = 'images/' . $nom;
        $destination = __DIR__ . '/../../../data/' . $chemin;
        if (!move_uploaded_file($fichier['tmp_name'], $destination)) {
            die('Impossible de sauvegarder le logo');
        }
        return $chemin;
    }

    public function donner_avis(): void{
        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(404);
            exit;
        }


        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);
        $note = filter_var($_POST['note'] ?? null , FILTER_VALIDATE_INT);
        $description_avis = trim($_POST['description_avis'] ?? '');


        if ($id_jeux === false || $id_jeux === null || $note === false || $note === null || $note < 1 || $note > 5) {
            http_response_code(400);
            exit('Informations invalides');
        }

        $jeu = $this->jeuxRepository->findById($id_jeux);

        if ($jeu === null) {
            http_response_code(404);
            exit('Jeu non trouvée');
        }

        $id_utilisateur = $_SESSION['id_utilisateur'] ?? null;

        if ($id_utilisateur === null) {
            http_response_code(401);
            exit('Creer un compte avant de donner un avis');
        }
        if(!$this->jeuxRepository->adejaposterunavis($id_utilisateur ,$id_jeux)) {
            $this->jeuxRepository->donner_avis(
                $id_utilisateur,
                $id_jeux,
                $description_avis,
                $note
            );
        }else{
            $this->jeuxRepository->modifier_avis(
                $id_utilisateur,
                $id_jeux,
                $description_avis,
                $note
            );
        }
        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);
        exit;
    }

    public function modifier_avis(): void{
        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(404);
            exit;
        }


        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);
        $note = filter_var($_POST['note'] ?? null , FILTER_VALIDATE_INT);
        $description_avis = trim($_POST['description_avis'] ?? '');


        if ($id_jeux === false || $id_jeux === null || $note === false || $note === null || $note < 1 || $note > 5 || $description_avis === '') {
            http_response_code(400);
            exit('Informations invalides');
        }

        $jeu = $this->jeuxRepository->findById($id_jeux);

        if ($jeu === null) {
            http_response_code(404);
            exit('Jeu non trouvée');
        }

        $id_utilisateur = $_SESSION['id_utilisateur'] ?? null;

        if($id_utilisateur == null){
            http_response_code(404);
            exit('Utilisateur introuvable');
        }

    $this->jeuxRepository->modifier_avis(
            $id_utilisateur,
            $id_jeux,
            $description_avis,
            $note
        );

        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);
        exit;
    }


    public function supprimer_avis(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(404);
            exit;
        }

        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }
        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);

        $id_utilisateur = $_SESSION['id_utilisateur'] ?? null;

        if ($id_jeux === false || $id_jeux === null  || $id_utilisateur === null) {
            http_response_code(400);
            exit;
        }

        $this->jeuxRepository->supprimer_avis($id_utilisateur, $id_jeux);

        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);

        exit;

    }

    private function getUtilisateurConnecteRole(): int{
        $idUtilisateur = $_SESSION['id_utilisateur'] ?? null;
        if ($idUtilisateur === null) {
            return 0;// 0 dans autorisation retourne false
        }
        $u = $this->utilisateurRepository->findById((int) $idUtilisateur);
        if($u === null){
            http_response_code(404);
            exit;
        }

        return $u->getRole();
    }

    public function modifier_studio(): void{
        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(404);
            exit;
        }
        $id_jeux = filter_var($_POST['id_jeux'] ?? null, FILTER_VALIDATE_INT);
        $id_studio = $_POST['id_studio'] ?? [];

        if ($id_jeux === false || $id_jeux === null || $id_studio === false || $id_studio === null) {
            http_response_code(400);
            exit('Informations invalides');
        }

        $jeu = $this->jeuxRepository->findById($id_jeux);
        $studio = $this->studioRepository->findById($id_studio);
        if ($jeu === null ) {
            http_response_code(404);
            exit('Jeu non trouvée');
        }

        if ($studio === null) {
            http_response_code(404);
            exit('Studio non trouvée');
        }

        $id_utilisateur = $_SESSION['id_utilisateur'] ?? null;

        if($id_utilisateur == null){
            http_response_code(404);
            exit('Utilisateur introuvable');
        }
        $this->jeuxRepository->modifier_studio(
            $id_jeux,
            $id_studio,
        );

        header('Location: index.php?module=jeux&route=detail&id_jeux=' . $id_jeux);
        exit;
    }



}