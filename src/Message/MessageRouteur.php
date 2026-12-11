<?php

class MessageRouteur {
    private MessageController $messageController;
    public function __construct(MessageController  $messageController){
        $this->messageController = $messageController;
    }

    public function router()
    {
        $route = $_GET["route"] ?? null;

        if ($route === "creerMessage"){
            if($_SERVER["REQUEST_METHOD"] === "POST"){
                $this->messageController->creerMessage();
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

