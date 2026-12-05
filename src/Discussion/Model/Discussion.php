<?php

Class Discussion {
    private int $id_discussion;
    private int $id_createur;
    private string $titre;
    private int $id_jeux;

    public function __construct(int $id_discussion , int $id_createur,string $titre,int $id_jeux ){
        $this->id_discussion = $id_discussion;
        $this->id_createur = $id_createur;
        $this->titre = $titre;
        $this->id_jeux = $id_jeux;
    }

    public function getIdDiscussion(): int{return $this->id_discussion;}
    public function getIdCreateur(): int{return $this->id_createur;}
    public function getTitre(): string{return $this->titre;}
    public function getIdJeux(): int{return $this->id_jeux;}
}
