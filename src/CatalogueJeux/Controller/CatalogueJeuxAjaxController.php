<?php
require_once __DIR__ . '/../../Commun/Json.php';
require_once __DIR__ . '/../Model/CatalogueJeuxRepository.php';

class CatalogueJeuxAjaxController{
    private CatalogueJeuxRepository $repository;

    public function __construct(){
        $this->repository = new CatalogueJeuxRepository();
    }

    public function rechercher(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            Json::repondre(['erreur' => 'Authentification requise'], 401);
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            Json::repondre(['erreur' => 'Méthode non autorisée'], 405);
        }

        $q = $_GET['q'] ?? null;
        if (!is_string($q)) {
            Json::repondre(['erreur' => 'Paramètre invalide'], 400);
        }

        $q = trim($q);
        $jeux = ($q === '') ? $this->repository->lister() : $this->repository->rechercher($q);

        Json::repondre(['jeux' => array_map(fn($j) => $j->toArray(), $jeux)]);
    }
}
