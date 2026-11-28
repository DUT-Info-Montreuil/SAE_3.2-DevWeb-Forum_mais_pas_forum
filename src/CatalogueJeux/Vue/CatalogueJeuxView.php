<?php
require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';

class CatalogueJeuxView extends Vue{
    public function liste(array $jeux): void{
        $this->debutContenu();
        ?>
        <h1>Catalogue de jeux</h1>

        <label for="recherche-jeux">Rechercher un jeu ou un genre</label>
        <input type="search" id="recherche-jeux" autocomplete="off" aria-describedby="etat-recherche">
        <p id="etat-recherche" role="status"></p>

        <div id="catalogue-jeux">
            <?php $this->cartes($jeux); ?>
        </div>
        <?php
        $this->afficherPage('Catalogue de jeux');
    }

    private function cartes(array $jeux): void{
        if (count($jeux) === 0) {
            echo '<p>Aucun jeu trouvé.</p>';
            return;
        }
        foreach ($jeux as $jeu) {
            ?>
            <article class="jeu">
                <img src="images/<?= e($jeu->getLogo()) ?>" alt="Logo de <?= e($jeu->getNom()) ?>" width="64" height="64">
                <h2><?= e($jeu->getNom()) ?></h2>
                <p class="genres"><?= e($jeu->getGenres()) ?></p>
                <p class="description"><?= e($jeu->getDescription()) ?></p>
            </article>
            <?php
        }
    }
}
