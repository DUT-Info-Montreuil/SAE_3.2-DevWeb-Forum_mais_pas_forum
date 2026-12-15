<?php
require_once __DIR__ . '/../Model/DemandeRepository.php';
require_once __DIR__ . '/../../Jeux/Model/Jeux.php';
require_once __DIR__ . '/../../Jeux/Model/JeuxRepository.php';
require_once __DIR__ . '/../../Studio/Model/Studio.php';
require_once __DIR__ . '/../../Studio/Model/StudioRepository.php';
require_once __DIR__ . '/../View/DemandeView.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class DemandeController{

    private const ROLE_ADMIN = 1;
    private const LONGUEUR_MAX = 256;

    private DemandeRepository $demandeRepository;
    private JeuxRepository $jeuxRepository;
    private DemandeView $demandeView;
    private StudioRepository $studioRepository;
    private ?int $id_role = null;

    public function __construct(DemandeRepository $demandeRepository , JeuxRepository $jeuxRepository , DemandeView $demandeView , StudioRepository $studioRepository){
        $this->demandeRepository = $demandeRepository;
        $this->jeuxRepository = $jeuxRepository;
        $this->demandeView = $demandeView;
        $this->studioRepository = $studioRepository;
    }

    //Utilisateur

    public function mesDemandes(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $demandes = $this->demandeRepository->findByUtilisateur($id_utilisateur);
        $this->demandeView->afficherMesDemandes($demandes , $this->menu($id_utilisateur));
    }

    public function formulaireAjout(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $this->demandeView->afficherFormulaireAjout($this->menu($id_utilisateur) , $this->studioRepository->findAll());
    }

    public function formulaireModification(int $id_jeux): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $jeu = $this->jeuxRepository->findById($id_jeux);
        if($jeu === null){
            http_response_code(404);
            die("Jeu introuvable");
        }
        $this->demandeView->afficherFormulaireModification($jeu , $this->menu($id_utilisateur));
    }

    public function formulaireStudio(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $this->demandeView->afficherFormulaireStudio($this->menu($id_utilisateur));
    }

    public function formulaireSuppression(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $this->demandeView->afficherFormulaireSuppression($this->menu($id_utilisateur) , $this->jeuxRepository->findAll());
    }

    public function choisirJeuModification(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $this->demandeView->afficherChoixJeuModification($this->menu($id_utilisateur) , $this->jeuxRepository->findAll());
    }

    public function creer(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $this->verifierCsrf();

        $type = $this->champ("type_demande");
        if(!in_array($type , Demande::TYPES , true)){
            http_response_code(400);
            die("Type de demande invalide");
        }

        $id_jeux = null;
        $jeu = null;
        if($type === 'modification' || $type === 'suppression'){
            $id_jeux = filter_var($_POST["id_jeux"] ?? null , FILTER_VALIDATE_INT);
            if($id_jeux === false || $id_jeux === null || $id_jeux <= 0){
                http_response_code(404);
                die("Jeu introuvable");
            }
            $jeu = $this->jeuxRepository->findById($id_jeux);
            if($jeu === null){
                http_response_code(404);
                die("Jeu introuvable");
            }
        }

        $description_demande = $this->champ("description_demande");
        $nom_jeux = $this->champ("nom_jeux_propose");
        $description_jeux = $this->champ("description_jeux_propose");
        $config_minimal = $this->champ("configuration_minimal_propose");
        $config_requise = $this->champ("configuration_requise_propose");

        if($type === 'ajout' && $nom_jeux === ''){
            http_response_code(400);
            die("Le nom du jeu est obligatoire");
        }
        if($type === 'modification' && $description_demande === ''){
            http_response_code(400);
            die("Expliquez ce qui est incorrect dans la fiche");
        }
        if($type === 'suppression' && $description_demande === ''){
            http_response_code(400);
            die("Expliquez pourquoi ce jeu doit être supprimé");
        }
        if($type === 'studio' && ($nom_jeux === '' || $description_jeux === '')){
            http_response_code(400);
            die("Le nom et la description du studio sont obligatoires");
        }
        $id_studio = null;
        if($type === 'ajout'){
            if($config_minimal === '' || $config_requise === '' || $description_jeux === ''){
                http_response_code(400);
                die("Tous les champs du jeu sont obligatoires");
            }
            $id_studio = $this->studioChoisi();
        }
        foreach([$description_demande , $nom_jeux , $description_jeux , $config_minimal , $config_requise] as $valeur){
            if(mb_strlen($valeur) > self::LONGUEUR_MAX){
                http_response_code(400);
                die("Un champ est trop long (" . self::LONGUEUR_MAX . " caractères maximum)");
            }
        }

        if($type === 'suppression'){
            $nom_jeux = $jeu->getNom_jeux();// on garde le nom du jeu dans la demande pour l'historique
        }

        $cheminLogo = '';
        if($type === 'ajout' || $type === 'studio'){
            $dossier = ($type === 'studio') ? 'logo_Studio' : 'images';
            $cheminLogo = $this->enregistrerLogo($dossier);
            if($cheminLogo === null){
                http_response_code(400);
                die("Le logo est obligatoire");
            }
        }

        $demande = new Demande(0 , $type , 'en_cours' , date('Y-m-d') , $description_demande , $nom_jeux , $description_jeux , $config_minimal , $config_requise , $id_utilisateur , $id_jeux , '' , '' , $cheminLogo , $id_studio);
        $this->demandeRepository->commencerTransaction();
        try{
            $id_demande = $this->demandeRepository->creer($demande);
            $this->demandeRepository->validerTransaction();
        }catch(Throwable $erreur){
            $this->demandeRepository->annulerTransaction();
            $this->supprimerLogo($cheminLogo);
            throw $erreur;
        }

        if($type === 'ajout'){
            $message = "Nouvelle demande d'ajout : " . $nom_jeux;
        }elseif($type === 'studio'){
            $message = "Nouvelle demande de studio : " . $nom_jeux;
        }elseif($type === 'suppression'){
            $message = "Nouvelle demande de suppression : " . $nom_jeux;
        }else{
            $message = "Nouvelle demande de modification : " . $jeu->getNom_jeux();
        }
        $this->demandeRepository->notifierAdmins($id_demande , $message);

        header("Location: index.php?module=demande&route=detail&id_demande=" . $id_demande);
        exit;
    }

    public function detail(int $id_demande): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $demande = $this->demandeRepository->findById($id_demande);
        // un utilisateur ne voit que ses demandes (404 pour ne pas reveler qu'elle existe)
        if($demande === null || (!$this->estAdmin() && $demande->getId_utilisateur() !== $id_utilisateur)){
            http_response_code(404);
            die("Demande introuvable");
        }
        $peutTraiter = $this->estAdmin() && $demande->getStatut() === 'en_cours';
        $studios = [];
        if($demande->getType() === 'ajout'){
            $studio = $demande->getId_studio() === null ? null : $this->studioRepository->findById($demande->getId_studio());
            if($studio !== null){
                $studios[] = $studio;
            }
        }
        $this->demandeView->afficherDetail($demande , $peutTraiter , $this->menu($id_utilisateur) , $studios);
    }

    public function notifications(): void{
        $id_utilisateur = $this->idUtilisateurConnecte();
        $notifications = $this->demandeRepository->findNotifications($id_utilisateur);
        $menu = $this->menu($id_utilisateur);
        $this->demandeRepository->marquerNotificationsLues($id_utilisateur);
        $this->demandeView->afficherNotifications($notifications , $menu);
    }

    //Administrateur

    public function listeAdmin(): void{
        $id_utilisateur = $this->exigerAdmin();
        $statut = $_GET["statut"] ?? 'en_cours';
        if(!is_string($statut) || !in_array($statut , Demande::STATUTS , true)){
            $statut = 'en_cours';
        }
        $demandes = $this->demandeRepository->findByStatut($statut);
        $this->demandeView->afficherListeAdmin($demandes , $statut , $this->menu($id_utilisateur));
    }

    public function accepter(): void{
        $this->traiter('acceptee');
    }

    public function refuser(): void{
        $this->traiter('refusee');
    }

    private function traiter(string $nouveauStatut): void{
        $this->exigerAdmin();
        $this->verifierCsrf();

        $id_demande = filter_var($_POST["id_demande"] ?? null , FILTER_VALIDATE_INT);
        if($id_demande === false || $id_demande === null){
            http_response_code(400);
            die("Identifiant incorrect");
        }
        $demande = $this->demandeRepository->findById($id_demande);
        if($demande === null){
            http_response_code(404);
            die("Demande introuvable");
        }
        if($demande->getStatut() !== 'en_cours'){
            http_response_code(409);
            die("Cette demande a déjà été traitée");
        }


        $this->demandeRepository->commencerTransaction();
        try{
            if($nouveauStatut === 'acceptee'){
                $this->appliquer($demande);
            }
            if(!$this->demandeRepository->changerStatut($id_demande , $nouveauStatut)){
                throw new RuntimeException("Demande déjà traitée");
            }
            $decision = ($nouveauStatut === 'acceptee') ? "acceptée" : "refusée";
            $this->demandeRepository->notifier($demande->getId_utilisateur() , $id_demande , "Votre demande concernant « " . $demande->getTitre() . " » a été " . $decision);
            $this->demandeRepository->validerTransaction();
        }catch(Throwable $erreur){
            $this->demandeRepository->annulerTransaction();
            throw $erreur;
        }

        if($nouveauStatut === 'refusee' && in_array($demande->getType() , ['ajout' , 'studio'] , true)){
            $this->supprimerLogo($demande->getLogo_propose());
        }

        header("Location: index.php?module=demande&route=liste_admin");
        exit;
    }

    // ajoute le jeu demande ou applique les corrections proposees
    private function appliquer(Demande $demande): void{
        if($demande->getType() === 'studio'){
            $studio = new Studio(0 , $demande->getNom_propose() , $demande->getDescription_propose() , $demande->getLogo_propose());
            $this->studioRepository->creerStudio($studio);
            return;
        }

        if($demande->getType() === 'suppression'){
            if($demande->getId_jeux() === null || $this->jeuxRepository->findById($demande->getId_jeux()) === null){
                throw new RuntimeException("Le jeu à supprimer n'existe plus");
            }
            // on detache d'abord les demandes liees au jeu, sinon ON DELETE CASCADE effacerait aussi cette demande
            $this->demandeRepository->detacherJeu($demande->getId_jeux());
            $this->jeuxRepository->supprimer($demande->getId_jeux());
            return;
        }

        if($demande->getType() === 'ajout'){
            $jeu = new Jeux(0 , $demande->getNom_propose() , $demande->getConfig_minimal_propose() , $demande->getConfig_requise_propose() , $demande->getDescription_propose() , $demande->getLogo_propose());
            $id_jeux = $this->jeuxRepository->ajouter($jeu);
            if($demande->getId_studio() !== null){
                $this->jeuxRepository->relationDevelopper((int) $id_jeux , $demande->getId_studio());
            }
            return;
        }

        $actuel = $demande->getId_jeux() === null ? null : $this->jeuxRepository->findById($demande->getId_jeux());
        if($actuel === null){
            throw new RuntimeException("Le jeu à modifier n'existe plus");
        }
        $jeu = new Jeux(
            $actuel->getId() ,
            $this->choisir($demande->getNom_propose() , $actuel->getNom_jeux()) ,
            $this->choisir($demande->getConfig_minimal_propose() , $actuel->getConfig_minimal()) ,
            $this->choisir($demande->getConfig_requise_propose() , $actuel->getConfig_requise()) ,
            $this->choisir($demande->getDescription_propose() , $actuel->getDescription()) ,
            $actuel->getLogo()
        );
        $this->jeuxRepository->modifier($jeu);
    }


    // verifie le studio choisi (il doit exister) et renvoie son id
    private function studioChoisi(): int{
        $id = filter_var($_POST["id_studio"] ?? null , FILTER_VALIDATE_INT);
        if($id === false || $id === null || $id <= 0 || $this->studioRepository->findById($id) === null){
            http_response_code(400);
            die("Choisissez un studio valide");
        }
        return $id;
    }


    private function enregistrerLogo(string $dossier = 'images'): ?string{
        $fichier = $_FILES['logo'] ?? null;
        if(!is_array($fichier) || !isset($fichier['error']) || is_array($fichier['error'])){
            die('Envoi invalide ou trop volumineux');
        }
        if($fichier['error'] === UPLOAD_ERR_NO_FILE){
            return null;
        }
        if($fichier['error'] !== UPLOAD_ERR_OK){
            die('Echec du transfert du logo');
        }
        if($fichier['size'] > 2 * 1024 * 1024){
            die('Logo trop volumineux');
        }
        $types = ['image/png' => 'png' , 'image/jpeg' => 'jpg' , 'image/svg+xml' => 'svg'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        if(!isset($types[$mime])){
            die('Seuls PNG, JPEG et SVG sont acceptes');
        }
        $chemin = $dossier . '/' . bin2hex(random_bytes(16)) . '.' . $types[$mime];
        if(!move_uploaded_file($fichier['tmp_name'] , __DIR__ . '/../../../data/' . $chemin)){
            die('Impossible de sauvegarder le logo');
        }
        return $chemin;
    }

    private function supprimerLogo(string $chemin): void{
        if(preg_match('~\\A(images|logo_Studio)/[a-f0-9]{32}\\.(png|jpg|svg)\\z~' , $chemin) !== 1){
            return;
        }
        $fichier = __DIR__ . '/../../../data/' . $chemin;
        if(is_file($fichier)){
            unlink($fichier);
        }
    }

    private function choisir(string $propose , string $actuel): string{
        return $propose !== '' ? $propose : $actuel;
    }



    // la connexion enregistre $_SESSION["id_utilisateur"]
    private function idUtilisateurConnecte(): int{
        $id_utilisateur = filter_var($_SESSION["id_utilisateur"] ?? null , FILTER_VALIDATE_INT);
        if($id_utilisateur === false || $id_utilisateur === null || $id_utilisateur <= 0){
            http_response_code(403);
            die("Vous devez être connecté");
        }
        $this->id_role = $this->demandeRepository->findRole($id_utilisateur);
        if($this->id_role === null){
            http_response_code(403);
            die("Vous devez être connecté");
        }
        return $id_utilisateur;
    }

    private function estAdmin(): bool{
        return $this->id_role === self::ROLE_ADMIN;
    }

    private function exigerAdmin(): int{
        $id_utilisateur = $this->idUtilisateurConnecte();
        if(!$this->estAdmin()){
            http_response_code(403);
            die("Accès réservé aux administrateurs");
        }
        return $id_utilisateur;
    }



    private function verifierCsrf(): void{
        if(!Csrf::verifier($_POST["csrf"] ?? null)){
            http_response_code(403);
            die("Jeton CSRF invalide");
        }
    }

    private function champ(string $nom): string{
        $valeur = $_POST[$nom] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }

    private function menu(int $id_utilisateur): array{
        return [
            "admin" => $this->estAdmin() ,
            "notifications" => $this->demandeRepository->compterNotificationsNonLues($id_utilisateur)
        ];
    }

}