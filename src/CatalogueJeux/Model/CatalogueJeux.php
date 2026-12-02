<?php
class CatalogueJeux{
    private int $id;
    private string $nom;
    private string $description;
    private string $logo;
    private ?string $genres = NULL;
    private ?float $noteMoyenne;
    private int $nbAvis;
    private int $visiteurs;

    public function __construct(int $id, string $nom, string $description, string $logo, ?string $genres,
                                float $noteMoyenne = null, int $nbAvis = 0, int $visiteurs = 0){
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->logo = $logo;
        $this->genres = $genres ?? 'Aucun genre';
        $this->noteMoyenne = $noteMoyenne;
        $this->nbAvis = $nbAvis;
        $this->visiteurs = $visiteurs;
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): string { return $this->description ?? ''; }
    public function getLogo(): string { return $this->logo; }
    public function getGenres(): string { return $this->genres ?? ''; }
    public function getNoteMoyenne(): ?float { return $this->noteMoyenne; }
    public function getNbAvis(): int { return $this->nbAvis; }
    public function getVisiteurs(): int { return $this->visiteurs; }

    public function toArray(): array{
        return [
            'id'           => $this->id,
            'nom'          => $this->nom,
            'description'  => $this->getDescription(),
            'logo'         => $this->logo,
            'genres'       => $this->getGenres(),
            'note_moyenne' => $this->noteMoyenne,
            'nb_avis'      => $this->nbAvis,
            'visiteurs'    => $this->visiteurs,
        ];
    }
}
