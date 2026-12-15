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
                    Nom du site : MonSite<br>
                    Responsable de publication : ...<br>
                    Adresse : ...<br>
                    Contact : ...
                </p>
            </section>

        </div>
        <?php
        $this->afficherPage('Mention');

    }
}
?>
