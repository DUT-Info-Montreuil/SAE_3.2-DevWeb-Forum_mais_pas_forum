<?php
require_once __DIR__ . '/PageStatic.php';

class PolitiqueConfidentialite extends PageStatic {

    public function partieSpecifique()
    {
        $this->debutContenu();
        ?>

        <div class="container mt-4">
            <h1>Politique de confidantialité</h1>
            <h3>extrait de https://rgpd.com/fr/politique-de-confidentialite</h3>
            <section class="mt-4">
                <h2><b>Visiteurs du site Web</b></h2>
                <p>
                    Lorsque vous visitez notre site Web, nous utilisons des cookies pour le fonctionnement du site Web, sur lesquels vous pouvez en savoir plus dans notre politique en matière de cookies.
                </p>
            </section>

        </div>
        <?php
        $this->afficherPage('politique');

    }
}

