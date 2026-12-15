<?php
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => true,
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();

require_once __DIR__ . '/../src/Commun/Csrf.php';
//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
//Require Utilisateur
require_once __DIR__ . '/../src/Utilisateur/RouteurUtilisateur.php';
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';

//Require Jeux
require_once __DIR__ . '/../src/Jeux/Controller/JeuxController.php';
require_once __DIR__ . '/../src/Jeux/Model/Jeux.php';
require_once __DIR__ . '/../src/Jeux/Model/JeuxRepository.php';
require_once __DIR__ . '/../src/Jeux/View/JeuxView.php';
require_once __DIR__ . '/../src/Jeux/JeuxRouter.php';

//Module Demande
require_once __DIR__ . '/../src/Demande/Controller/DemandeController.php';
require_once __DIR__ . '/../src/Demande/Model/Demande.php';
require_once __DIR__ . '/../src/Demande/Model/DemandeRepository.php';
require_once __DIR__ . '/../src/Demande/View/DemandeView.php';
require_once __DIR__ . '/../src/Demande/DemandeRouter.php';

//Require Studio
require_once __DIR__ . '/../src/Studio/RouteurStudio.php';
require_once __DIR__ . '/../src/Studio/Controller/StudioController.php';
require_once __DIR__ . '/../src/Studio/Model/StudioRepository.php';
require_once __DIR__ . '/../src/Studio/Vue/StudioView.php';

//Require CatalogueJeux
require_once __DIR__ . '/../src/CatalogueJeux/CatalogueJeuxRouteur.php';
require_once __DIR__ . '/../src/CatalogueJeux/Controller/CatalogueJeuxController.php';
require_once __DIR__ . '/../src/CatalogueJeux/Model/CatalogueJeuxRepository.php';
require_once __DIR__ . '/../src/CatalogueJeux/Vue/CatalogueJeuxView.php';

//require Discussion
require_once __DIR__ . '/../src/Discussion/DiscussionRouteur.php';
require_once __DIR__ . '/../src/Discussion/Controller/DiscussionController.php';
require_once __DIR__ . '/../src/Discussion/View/DiscussionVue.php';
require_once __DIR__ . '/../src/Discussion/Model/DiscussionRepository.php';

//require Message
require_once __DIR__ . '/../src/Message/MessageRouteur.php';
require_once __DIR__ . '/../src/Message/View/MessageVue.php';
require_once __DIR__ . '/../src/Message/Model/MessageRepository.php';
require_once __DIR__ . '/../src/Message/Controller/MessageController.php';

//require Commun
require_once __DIR__ . '/../src/Commun/CommunRouteur.php';
require_once __DIR__ . '/../src/Commun/pageStatic/mentionsLegal.php';
require_once __DIR__ . '/../src/Commun/pageStatic/PolitiqueConfidentialite.php';
require_once __DIR__ . '/../src/Commun/pageStatic/PageStatic.php';


//lien test
//http://localhost/SAE_3.2-DevWeb-Forum_mais_pas_forum/



if (!isset($_SESSION["jeton"])){
    //echo "c bon ";
    $_SESSION["jeton"] = Csrf::jeton();//attribue un jeton
    //echo $_SESSION["jeton"];// afficher le jeton , pas obliger c juste pour test
}
else {

//	unset($_SESSION["jeton"]);//  pour vider une session du token

}

$module = $_GET['module'] ?? 'utilisateur';

if ($module ==='utilisateur'){
    $controleur = new UtilisateurController(new UtilisateurRepository ,new UtilisateurView );
    $routeur = new UtilisateurRouteur($controleur);
    $routeur->router();
}
elseif($module == "jeux"){
    $utilisateurrepository = new UtilisateurRepository();
    $jeuxview = new JeuxView();
    $jeuxrepository = new JeuxRepository();
    $controlleurjeux = new JeuxController($jeuxrepository , $jeuxview , new StudioRepository() , $utilisateurrepository ,new DiscussionRepository());
    $router = new JeuxRouteur($controlleurjeux);
    $router->router();
}elseif($module == "demande"){
    $demandeview = new DemandeView();
    $demanderepository = new DemandeRepository();
    $jeuxrepository = new JeuxRepository();
    $controlleurdemande = new DemandeController($demanderepository , $jeuxrepository , $demandeview , new StudioRepository());
    $router = new DemandeRouteur($controlleurdemande);
    $router->router();
}
elseif ($module == "studio") {
    $controleur = new StudioController(new StudioRepository() ,new StudioView() ,new UtilisateurRepository());
    $routeur = new RouteurStudio($controleur);
    $routeur->router();
}
elseif ($module == "catalogueJeu") {
    $controleur = new CatalogueJeuxController(new CatalogueJeuxRepository(), new CatalogueJeuxView());
    $routeur = new CatalogueJeuxRouteur($controleur);
    $routeur->router();
}
elseif ($module == "discussion") {
    $controleur = new DiscussionController(new DiscussionRepository(), new DiscussionVue(),new UtilisateurRepository() );
    $routeur = new DiscussionRouteur($controleur);
    $routeur->router();
}
elseif ($module === "message"){
    $controleur = new MessageController(new MessageRepository(), new MessageVue(),new UtilisateurRepository() );
    $routeur = new MessageRouteur($controleur);
    $routeur->router();
}
elseif ($module === "mentionsLegal" || $module === "politiqueConfidentialite") {
    $a = new mentionsLegal();
    $b = new politiqueConfidentialite();
   $router = new CommunRouteur($a ,$b);
   $router->router();
}
else{
    echo "Router invalide";
}
