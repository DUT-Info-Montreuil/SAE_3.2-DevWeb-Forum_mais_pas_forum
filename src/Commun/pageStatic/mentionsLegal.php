<?php

require_once __DIR__ . '/PageStatic.php';

class mentionsLegal extends PageStatic {

    public function partieSpecifique()
    {
        $this->debutContenu();
        ?>

        <div class="container mt-4">
            <h1>Mentions légales</h1>
            <section class="mt-4">
                <h2>Éditeur du site</h2>
                <p>
                    Nom du site : forum-mais-pas-forum.com<br>
                    Responsable de publication : Laigle , Chen , Kofti-Kouassi , Prouteau<br>
                    Adresse : 140 rue de la nouvelle france<br>
                    Contact : <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ">ici</a>
                </p>
            </section>

        </div>
        <?php
        $this->afficherPage('Mention');

    }
}
?>
