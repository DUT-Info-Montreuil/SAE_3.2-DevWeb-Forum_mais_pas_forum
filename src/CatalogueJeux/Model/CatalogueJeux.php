<?php
class CatalogueJeux{
    private int $id;
    private string $nom;
    private ?string $description;
    private string $logo;
    private ?string $genres;

    public function __construct(int $id, string $nom, ?string $description, string $logo, ?string $genres){
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->logo = $logo;
        $this->genres = $genres;
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): string { return $this->description ?? ''; }
    public function getLogo(): string { return $this->logo; }
    public function getGenres(): string { return $this->genres ?? ''; }

    public function toArray(): array{
        return [
            'id'          => $this->id,
            'nom'         => $this->nom,
            'description' => $this->getDescription(),
            'logo'        => $this->logo,
            'genres'      => $this->getGenres(),
        ];
    }
}
