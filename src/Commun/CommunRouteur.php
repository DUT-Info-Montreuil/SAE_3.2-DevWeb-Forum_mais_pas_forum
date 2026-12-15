<?php

class CommunRouteur
{
    private mentionsLegal $m;
    private politiqueConfidentialite $p;
    private PageStatic $pp;
    public function __construct(mentionsLegal $a ,politiqueConfidentialite $b) {
        $this->m = $a;
        $this->p = $b;
    }

    public function router()
    {
        $route = $_GET["module"] ?? "mentionsLegal";
        if($route === "mentionsLegal") {
            $this->pp = $this->m;
            $this->pp->afficher();
        }
        elseif ($route === "politiqueConfidentialite"){
            $this->pp = $this->p;
            $this->pp->afficher();
        }
        else{
            http_response_code(404);
            echo "Action inconnue";
        }

    }

}