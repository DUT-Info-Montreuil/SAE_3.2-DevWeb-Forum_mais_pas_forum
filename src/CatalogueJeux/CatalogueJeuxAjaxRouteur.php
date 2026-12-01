<?php
class CatalogueJeuxAjaxRouteur{
    private CatalogueJeuxAjaxController $controleur;

    public function __construct(CatalogueJeuxAjaxController $controleur){
        $this->controleur = $controleur;
    }

    public function router(): void{
        $route = $_GET['route'] ?? null;

        if (!is_string($route)) {
            Json::repondre(['erreur' => 'Action invalide'], 400);
        } elseif ($route === 'rechercher') {
            $this->controleur->rechercher();
        } else {
            Json::repondre(['erreur' => 'Action inconnue'], 404);
        }
    }
}
