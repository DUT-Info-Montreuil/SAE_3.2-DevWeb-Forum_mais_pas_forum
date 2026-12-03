<nav id="entete" >
    <ul class="lienEntete">
        <?php
          if (!empty($contexte['connecte'])) {
            ?>
              <li><a id="deconnection" href="index.php?module=utilisateur&amp;route=deconnecter">deconnection</a></li>

            <li><a href="index.php?module=demande&amp;route=formulaire_ajout">Demander un jeu</a></li>

        <li><a href="index.php?module=demande&amp;route=mes_demandes">Mes demandes</a></li>
        <li><a href="index.php?module=catalogueJeu&amp;route=liste">liste jeux</a></li>
        <li><a href="index.php?module=jeux&amp;route=liste">jeux</a></li>
        <li><a href="index.php?module=studio&amp;route=liste">liste studio</a></li>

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
    </ul>

</nav>