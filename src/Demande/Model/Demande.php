<?php
class Demande{
public const TYPES = ['ajout', 'modification', 'studio', 'suppression'];
public const STATUTS = ['en_cours', 'acceptee', 'refusee'];

private int $id_demande;
private string $type_demande;
private string $statut;
private string $date_demande;
private string $description_demande;
private string $nom_jeux_propose;
private string $description_jeux_propose;
private string $configuration_minimal_propose;
private string $configuration_requise_propose;
private int $id_utilisateur;
private ?int $id_jeux;
private string $nom_utilisateur;
private string $nom_jeux;
private string $logo_propose;
private ?int $id_studio;

public function __construct(int $id_demande , string $type_demande , string $statut , string $date_demande , string $description_demande , string $nom_jeux_propose , string $description_jeux_propose , string $configuration_minimal_propose , string $configuration_requise_propose , int $id_utilisateur , ?int $id_jeux , string $nom_utilisateur = '' , string $nom_jeux = '' , string $logo_propose = '' , ?int $id_studio = null){
    $this->id_demande = $id_demande;
    $this->type_demande = $type_demande;
    $this->statut = $statut;
    $this->date_demande = $date_demande;
    $this->description_demande = $description_demande;
    $this->nom_jeux_propose = $nom_jeux_propose;
    $this->description_jeux_propose = $description_jeux_propose;
    $this->configuration_minimal_propose = $configuration_minimal_propose;
    $this->configuration_requise_propose = $configuration_requise_propose;
    $this->id_utilisateur = $id_utilisateur;
    $this->id_jeux = $id_jeux;
    $this->nom_utilisateur = $nom_utilisateur;
    $this->nom_jeux = $nom_jeux;
    $this->logo_propose = $logo_propose;
    $this->id_studio = $id_studio;
}

public function getId(): int{
    return $this->id_demande;
}

public function getType(): string{
    return $this->type_demande;
}

public function getStatut(): string{
    return $this->statut;
}

public function getDate(): string{
    return $this->date_demande;
}

public function getDescription(): string{
    return $this->description_demande;
}

public function getNom_propose(): string{
    return $this->nom_jeux_propose;
}

public function getDescription_propose(): string{
    return $this->description_jeux_propose;
}

public function getConfig_minimal_propose(): string{
    return $this->configuration_minimal_propose;
}

public function getConfig_requise_propose(): string{
    return $this->configuration_requise_propose;
}

public function getLogo_propose(): string{
    return $this->logo_propose;
}

public function getId_studio(): ?int{
    return $this->id_studio;
}

public function getId_utilisateur(): int{
    return $this->id_utilisateur;
}

public function getId_jeux(): ?int{
    return $this->id_jeux;
}

public function getNom_utilisateur(): string{
    return $this->nom_utilisateur;
}

public function getNom_jeux(): string{
    return $this->nom_jeux;
}

// nom a afficher dans les listes : le jeu propose (ajout) ou le jeu concerne (modification)
public function getTitre(): string{
    if($this->type_demande === 'ajout' || $this->type_demande === 'studio'){
        return $this->nom_jeux_propose;
    }
    // suppression : le nom est garde dans la demande car le jeu n'existera plus apres acceptation
    if($this->type_demande === 'suppression' && $this->nom_jeux_propose !== ''){
        return $this->nom_jeux_propose;
    }
    return $this->nom_jeux;
}

public static function fromArray(array $data): self{
    return new self(
        (int) $data["id_demande"] ,
        $data["type_demande"] ,
        $data["statut"] ,
        $data["date_demande"] ,
        $data["description_demande"] ?? '' ,
        $data["nom_jeux_propose"] ?? '' ,
        $data["description_jeux_propose"] ?? '' ,
        $data["configuration_minimal_propose"] ?? '' ,
        $data["configuration_requise_propose"] ?? '' ,
        (int) $data["id_utilisateur"] ,
        $data["id_jeux"] === null ? null : (int) $data["id_jeux"] ,
        $data["nom_utilisateur"] ?? '' ,
        $data["nom_jeux"] ?? '' ,
        $data["logo_propose"] ?? '' ,
        isset($data["id_studio"]) ? (int) $data["id_studio"] : null
    );
}

}
?>