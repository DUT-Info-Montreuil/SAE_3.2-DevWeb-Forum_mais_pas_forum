<?php
require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';

class CatalogueJeuxView extends Vue{
    public function liste(array $jeux): void{
        $this->debutContenu();
        ?>
        <h1 >Catalogue de jeux</h1>

        <label for="recherche-jeux">Rechercher un jeu ou un genre</label>
        <input type="search" id="recherche-jeux" autocomplete="off" aria-describedby="etat-recherche">

        <label for="tri-jeux">Trier par</label>
        <select id="tri-jeux">
            <option value="nom">Nom (A-Z)</option>
            <option value="popularite">Mieux notés</option>
            <option value="vues">Plus visités</option>
        </select>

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
        ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">
        <?php
        foreach ($jeux as $jeu) {
            $lien = 'index.php?module=jeux&amp;route=detail&amp;id_jeux=' . e((string) $jeu->getId());
            $note = $jeu->getNoteMoyenne();
            ?>

                <div class="col padding10px">
                    <article id="miniDeplacementJeux" class="card h-100 ">
                        <a  href="<?= $lien ?>">
                        <img class="card-img-top jeu-image" src="../data/<?= e($jeu->getLogo()) ?>"
                         alt="Voir le jeu <?= e($jeu->getNom()) ?>"
                         width="64"
                         height="64">
                        </a>
                <div class="card-body">
                <h2 class="card-title"><?= e($jeu->getNom()) ?></h2>
                <p class="card-text "><?= e($jeu->getGenres()) ?></p>
                <p class="card-text"><?= e($jeu->getDescription()) ?></p>
                <p class="card-text">
                    <?php if ($note === null) { ?>
                        Pas encore noté
                    <?php } else { ?>
                        Note : <?= e((string) $note) ?>/5 (<?= $jeu->getNbAvis() ?> avis)
                    <?php } ?>
                    | Visiteurs : <?= $jeu->getVisiteurs() ?>
                </p>
                </div>
            </article>
            </div>

            <?php
        }?>
        </div>
    <?php
    }
}
