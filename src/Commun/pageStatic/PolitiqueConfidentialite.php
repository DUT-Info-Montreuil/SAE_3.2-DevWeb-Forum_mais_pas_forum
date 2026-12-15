<?php
require_once __DIR__ . '/PageStatic.php';

class PolitiqueConfidentialite extends PageStatic {

    public function partieSpecifique()
    {
        $this->debutContenu();
        ?>

         <p>test</p>
        <?php
        $this->afficherPage('politique');

    }
}

