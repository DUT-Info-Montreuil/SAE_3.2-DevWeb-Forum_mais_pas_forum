<?php
require_once __DIR__ . '/../Profile/Controller/ProfileController.php';

class RouteurProfile
{
    private ProfileController $profileController;
    public function __construct(ProfileController $profileController) {
        $this->profileController = $profileController;
    }

    public function router() : void {

        $route = $_GET["route"] ?? "detail";

        if($route === "detail"){
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }
            $this->profileController->detaildemonprofile();
        }else if($route === "formulaire_modification"){
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(404);
                exit;
            }
            $this->profileController->formulairemodification();
        }else if($route === "modifier"){
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(404);
                exit;
            }
            $this->profileController->modifier();
        }

        else {
            http_response_code(404);
            echo "Action inconnue";
        }

    }
}