<?php
require_once __DIR__ . '/../Model/CatalogueJeuxRepository.php';
require_once __DIR__ . '/../Vue/CatalogueJeuxView.php';

class CatalogueJeuxController{
    private CatalogueJeuxRepository $repository;
    private CatalogueJeuxView $vue;

    public function __construct(CatalogueJeuxRepository $repository, CatalogueJeuxView $vue){
        $this->repository = $repository;
        $this->vue = $vue;
    }

    public function liste(): void{
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: index.php');
            exit;
        }
        $this->vue->liste($this->repository->lister());
    }
}
