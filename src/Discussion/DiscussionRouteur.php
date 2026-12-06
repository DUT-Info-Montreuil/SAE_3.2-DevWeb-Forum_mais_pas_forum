<?php


class DiscussionRouteur {
    private DiscussionController  $discussionController;
    public function __construct(DiscussionController  $discussionController){
        $this->discussionController = $discussionController;
    }

    public function router()
    {
        $route = $_GET["route"] ?? null;

        if($route === "supprimerDiscussion"){
            if($_SERVER["REQUEST_METHOD"] === "POST"){
                $id_disc = filter_input(INPUT_POST , "id_disc" , FILTER_VALIDATE_INT);
                if($id_disc === false || $id_disc === null){
                    http_response_code(404);
                    echo "Identifiant incorrect";
                    exit;
                }
                $this->discussionController->supprimerDiscussion($id_disc);
            }
            else{
                http_response_code(404);
                exit;
            }
        }
        elseif ($route === "creerDiscussion"){
            if($_SERVER["REQUEST_METHOD"] === "POST"){
                $this->discussionController->creerDiscussion();
            }
            else {
                http_response_code(404);
                exit;
            }
        }
        elseif ($route === "detailDiscussion"){
            if($_SERVER["REQUEST_METHOD"] === "GET"){
                $id_disc = filter_input(INPUT_GET , "id_disc" , FILTER_VALIDATE_INT);
                if($id_disc === false || $id_disc === null){
                    http_response_code(404);
                    echo "Identifiant incorrect";
                    exit;
                    }
                $this->discussionController->afficherDetailDiscussion($id_disc);
            }
            else {
                http_response_code(404);
                exit;
            }
        }
        else{
            http_response_code(404);
            echo "Action inconnue";
        }


    }

}

