<?php
class CatalogueJeux{
    private int $id;
    private string $nom;
    private ?string $description;
    private string $logo;
    private ?string $genres;
    private int $popularite;
    private int $vues;

    public function __construct(int $id, string $nom, ?string $description, string $logo, ?string $genres,
                                int $popularite = 0, int $vues = 0){
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->logo = $logo;
        $this->genres = $genres;
        $this->popularite = $popularite;
        $this->vues = $vues;
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): string { return $this->description ?? ''; }
    public function getLogo(): string { return $this->logo; }
    public function getGenres(): string { return $this->genres ?? ''; }
    public function getPopularite(): int { return $this->popularite; }
    public function getVues(): int { return $this->vues; }

    public function toArray(): array{
        return [
            'id'          => $this->id,
            'nom'         => $this->nom,
            'description' => $this->getDescription(),
            'logo'        => $this->logo,
            'genres'      => $this->getGenres(),
            'popularite'  => $this->popularite,
            'vues'        => $this->vues,
        ];
    }
}
