<?php
class ProfileController{

    private UtilisateurRepository $utilisateurRepository;
    private ProfileView $vue;
    public function __construct(UtilisateurRepository $utilisateurRepository , ProfileView $vue )
    {
        $this->utilisateurRepository = $utilisateurRepository;
        $this->vue = $vue;
    }

  public function detaildemonprofile(){


      if (!isset($_SESSION['id_utilisateur'])) {
          http_response_code(404);
          exit('Creer un compte sa ne vous coute rien');
      }

        $utilisateur = $this->utilisateurRepository->findById($_SESSION['id_utilisateur']);

        if($utilisateur === null){
            http_response_code(404);
            echo 'Compte introuvable';
            exit;
        }





        $this->vue->afficherProfile($utilisateur);
    }

    public function formulairemodification(): void {

        if (!isset($_SESSION['id_utilisateur'])) {
            http_response_code(403);
            exit;
        }

        $utilisateur = $this->utilisateurRepository->findById($_SESSION['id_utilisateur']);

        if ($utilisateur === null) {
            http_response_code(404);
            exit('Compte non existante');
        }

        $this->vue->afficherFormulaireModification($utilisateur);
    }

    public function modifier(): void {

        if (!isset($_SESSION['id_utilisateur'])) {
            http_response_code(404);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            exit;
        }

        if (!Csrf::verifier($_POST['jeton'] ?? null)) {
            http_response_code(403);
            die('Jeton CSRF invalide');
        }



        $utilisateur = $this->utilisateurRepository->findById($_SESSION['id_utilisateur']);

        if ($utilisateur === null) {
            http_response_code(404);
            exit('Compte introuvable');
        }




        $nouveauphoto = $this->enregistrerLogo();

        if ($nouveauphoto === null) {
            $cheminphoto = $utilisateur->getPhoto();
        } else {
            $cheminphoto = $nouveauphoto;
        }

        $nouveaubanniere = $this->enregistrerBanniere();

        if ($nouveaubanniere === null) {
            $cheminbanniere = $utilisateur->getBanniere();
        } else {
            $cheminbanniere = $nouveaubanniere;
        }

        $nouveauprofile = new Utilisateur(
            $utilisateur->getId(),
            $utilisateur->getNom(),
            $_POST['email'],
            $utilisateur->getMDP(),
            $utilisateur->getRole(),
            $cheminphoto,
            $cheminbanniere,
            $_POST['description']

        );

        try {
            $_SESSION['photo_profil'] = $cheminphoto;
            $this->utilisateurRepository->modifierProfil($nouveauprofile);
        }catch (Throwable $e) {
            if ($nouveauphoto !== null) {
                $dest = __DIR__ . '/../../../data/' . $nouveauphoto;
                if (is_file($dest)) {
                    unlink($dest);
                }
            }

            if ($nouveaubanniere !== null) {
                $dest = __DIR__ . '/../../../data/' . $nouveaubanniere;
                if (is_file($dest)) {
                    unlink($dest);
                }
            }

            throw $e;
        }

        header('Location: index.php?module=profile&route=detail&id=' . $utilisateur->getId());
        exit;
    }



    private function enregistrerBanniere(): ?string{
        $fichier = $_FILES['banniere'] ?? null;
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




    private function enregistrerLogo(): ?string{
        $fichier = $_FILES['photo'] ?? null;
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
}