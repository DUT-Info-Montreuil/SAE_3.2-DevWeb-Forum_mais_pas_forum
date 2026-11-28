<?php
require_once __DIR__ . '/../Model/CatalogueJeuxRepository.php';
require_once __DIR__ . '/../View/CatalogueJeuxView.php';

class CatalogueJeuxController{
    private CatalogueJeuxRepository $repository;
    private CatalogueJeuxView $vue;

    public function __construct(){
        $this->repository = new CatalogueJeuxRepository();
        $this->vue = new CatalogueJeuxView();
    }

    public function liste(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php');
            exit;
        }
        $this->vue->liste($this->repository->lister());
    }
}
