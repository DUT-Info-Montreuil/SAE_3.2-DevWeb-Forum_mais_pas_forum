<?php
class DemandeRouteur{

    private DemandeController $demandeController;

    public function __construct(DemandeController $demandeController){
        $this->demandeController = $demandeController;
    }

    public function router(): void{
        $route = $_GET["route"] ?? "mes_demandes";

        if($route === "mes_demandes"){
            $this->exigerMethode("GET");
            $this->demandeController->mesDemandes();

        }elseif($route === "formulaire_ajout"){
            $this->exigerMethode("GET");
            $this->demandeController->formulaireAjout();

        }elseif($route === "formulaire_modification"){
            $this->exigerMethode("GET");
            $this->demandeController->formulaireModification($this->idGet("id_jeux"));

        }elseif($route === "formulaire_studio"){
            $this->exigerMethode("GET");
            $this->demandeController->formulaireStudio();

        }elseif($route === "formulaire_suppression"){
            $this->exigerMethode("GET");
            $this->demandeController->formulaireSuppression();

        }elseif($route === "choisir_jeu_modification"){
            $this->exigerMethode("GET");
            $this->demandeController->choisirJeuModification();

        }elseif($route === "creer"){
            $this->exigerMethode("POST");
            $this->demandeController->creer();

        }elseif($route === "detail"){
            $this->exigerMethode("GET");
            $this->demandeController->detail($this->idGet("id_demande"));

        }elseif($route === "notifications"){
            $this->exigerMethode("GET");
            $this->demandeController->notifications();

        }elseif($route === "liste_admin"){
            $this->exigerMethode("GET");
            $this->demandeController->listeAdmin();

        }elseif($route === "accepter"){
            $this->exigerMethode("POST");
            $this->demandeController->accepter();

        }elseif($route === "refuser"){
            $this->exigerMethode("POST");
            $this->demandeController->refuser();

        }else{
            http_response_code(404);
            echo "Action inconnue";
        }
    }

    private function exigerMethode(string $methode): void{
        if($_SERVER["REQUEST_METHOD"] !== $methode){
            http_response_code(405);
            echo "Méthode non autorisée";
            exit;
        }
    }

    private function idGet(string $nom): int{
        $id = filter_input(INPUT_GET , $nom , FILTER_VALIDATE_INT);
        if($id === false || $id === null){
            http_response_code(400);
            die("Identifiant incorrect");
        }
        return $id;
    }

}