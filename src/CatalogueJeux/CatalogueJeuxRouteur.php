<?php
class CatalogueJeuxRouteur{
    private CatalogueJeuxController $controleur;

    public function __construct(CatalogueJeuxController $controleur){
        $this->controleur = $controleur;
    }

    public function router(): void{
        $route = $_GET['route'] ?? 'liste';

        if (!is_string($route)) {
            http_response_code(400);
            echo 'Action invalide';
            return;
        }

        if ($route === 'liste') {
            $this->controleur->liste();
        } else {
            http_response_code(404);
            echo 'Page introuvable';
        }
    }
}