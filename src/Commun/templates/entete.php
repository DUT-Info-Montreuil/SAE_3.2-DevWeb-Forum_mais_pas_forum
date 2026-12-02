<nav>
        <?php
          if (!empty($contexte['connecte'])) {
            ?>
            <form action="index.php?module=utilisateur&route=deconnecter" method="post">
            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
            <button type="submit">Deconnexion</button>
            </form>

            <a href="index.php?module=demande&amp;route=formulaire_ajout">Demander un jeu</a>

            <a href="index.php?module=demande&amp;route=mes_demandes">Mes demandes</a>
            <a href="index.php?module=catalogueJeu&amp;route=liste">liste jeux</a>
            <a href="index.php?module=jeux&amp;route=liste">jeux</a>
            <a href="index.php?module=studio&amp;route=liste">liste studio</a>

            <a href="index.php?module=utilisateur&amp;route=test">
                test
            </a>
            <?php
        }
          else { // si pas connecter il aura sa
              // voir pour plus tard
              ?>
<!--              <a href="index.php?module=utilisateur&amp;route=inscrire">Inscription</a>-->
<!--              <a href="index.php?module=utilisateur&amp;route=connexion">Connexion</a>-->
              <a href="index.php?module=utilisateur&amp;route=connexionAdmin">ConnexionAdmin</a><!--a retirer dans la branche main -->
              <a href="index.php?module=utilisateur&amp;route=connexionUtilisateur">ConnexionUtilisateur</a>
    <?php
          }
    ?>


</nav>