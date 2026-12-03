<?php
class  JeuxRouteur{
    private JeuxController  $jeuxController;

    public function __construct(JeuxController  $jeuxController){
        $this->jeuxController = $jeuxController;
    }

    public function router(): void{
        $route = $_GET["route"] ?? "liste";
        if($route === "liste"){
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }
            $this->jeuxController->liste();
        }elseif($route === "detail"){
            $id_jeux = filter_input(INPUT_GET , "id_jeux" , FILTER_VALIDATE_INT);

            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }

            if($id_jeux === false || $id_jeux === null){
                http_response_code(404);
                echo "Identifiant incorrect";
                exit;
            }


                $this->jeuxController->detail($id_jeux);

        }elseif($route === "formulaire_modification"){
            $id_jeux = filter_input(INPUT_GET , "id_jeux" , FILTER_VALIDATE_INT);

            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }

            if($id_jeux === false || $id_jeux === null){
                http_response_code(404);
                echo "Identifiant incorrect";
                exit;
            }




            $this->jeuxController->formulaireModification($id_jeux);

        }elseif($route === "modifier"){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }else{
                $this->jeuxController->modifier();
            }

        }elseif($route === "ajouter"){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }
            $this->jeuxController->ajouter();
        }elseif($route === "supprimer"){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }
            $this->jeuxController->supprimer();
        }

        elseif ($route === "formulaire_ajout"){
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }
            $this->jeuxController->formulaireAjout();
        }elseif($route === 'donner_avis'){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }

        $this->jeuxController->donner_avis();
        }elseif($route === 'supprimer_avis'){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }
            $this->jeuxController->supprimer_avis();
        }elseif($route === 'modifier_avis'){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }
        $this->jeuxController->modifier_avis();
        }elseif($route === "modifier_studio"){
            $idStudio = filter_input(INPUT_GET, "studio", FILTER_VALIDATE_INT);
            if ($_SERVER["REQUEST_METHOD"] !== "GET") {
                http_response_code(404);
                exit;
            } elseif ($idStudio === false || $idStudio === null) {
                http_response_code(404);
                echo "Identifiant incorrect";
                exit;
            }
            $this->jeuxController->modifier_studio();
        }


    }

}