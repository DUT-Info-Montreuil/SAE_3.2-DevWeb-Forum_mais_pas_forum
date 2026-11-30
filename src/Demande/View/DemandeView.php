<?php
require_once __DIR__ . '/../Model/Demande.php';
require_once __DIR__ . '/../../Jeux/Model/Jeux.php';
require_once __DIR__ . '/../../Commun/Xss.php';//méthode e()
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Vue.php';

class DemandeView extends Vue
{

    public function afficherMesDemandes(array $demandes , array $menu): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Mes demandes</h1>
        <?php
        if(count($demandes) === 0){
            echo '<p>Vous n\'avez fait aucune demande.</p>';
        }else{
            $this->afficherTableau($demandes , false);
        }
        $this->afficherPage('Mes demandes');
    }

    public function afficherFormulaireAjout(array $menu , array $studios): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Demander l'ajout d'un jeu</h1>
        <form id="formulaire-jeux" method="post" action="index.php?module=demande&amp;route=creer" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
            <input type="hidden" name="type_demande" value="ajout">

            <label for="nom_jeux_propose">Nom</label>
            <input type="text" id="nom_jeux_propose" name="nom_jeux_propose" maxlength="256" required><br>

            <label> Studio développeur du jeu</label>
            <?php foreach ($studios as $studio){ ?>
                <div>
                    <input type="checkbox" name="id_studio[]" id="studio<?= $studio->getIdStudio() ?>" value="<?= $studio->getIdStudio() ?>">
                    <label for="studio<?= $studio->getIdStudio() ?>">
                        <?= e($studio->getNomStudio()) ?>
                    </label>
                </div>
            <?php } ?>
            <p id="erreur-studio" role="alert"></p>
            <br>

            <label for="logo">logo</label>
            <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/svg+xml" required><br>

            <label for="configuration_minimal_propose">configuration minimal</label>
            <input type="text" id="configuration_minimal_propose" name="configuration_minimal_propose" maxlength="256" required><br>

            <label for="configuration_requise_propose">configuration requise</label>
            <input type="text" id="configuration_requise_propose" name="configuration_requise_propose" maxlength="256" required><br>

            <textarea name="description_jeux_propose" rows="5" cols="40" maxlength="256" required placeholder="Description du jeu"></textarea><br>

            <textarea name="description_demande" rows="3" cols="40" maxlength="256" placeholder="Un mot pour l'administrateur (facultatif)"></textarea><br>

            <button type="submit">Envoyer la demande</button>
            <a href="index.php?module=demande&amp;route=mes_demandes">Retour</a>
        </form>
        <?php
        $this->afficherPage('Demander l\'ajout d\'un jeu');
    }

    public function afficherFormulaireModification(Jeux $jeu , array $menu): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Signaler une erreur sur « <?= e($jeu->getNom_jeux()) ?> »</h1>
        <p>Corrigez les champs incorrects. Un champ laissé vide ne sera pas modifié.</p>
        <form action="index.php?module=demande&amp;route=creer" method="post">
            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
            <input type="hidden" name="type_demande" value="modification">
            <input type="hidden" name="id_jeux" value="<?= $jeu->getId() ?>">

            <label for="description_demande">Qu'est-ce qui est incorrect ?</label>
            <textarea id="description_demande" name="description_demande" rows="3" cols="40" maxlength="256" required></textarea>

            <label for="nom_jeux_propose">Nom du jeu</label>
            <input type="text" id="nom_jeux_propose" name="nom_jeux_propose" maxlength="256" value="<?= e($jeu->getNom_jeux()) ?>">

            <label for="description_jeux_propose">Description</label>
            <textarea id="description_jeux_propose" name="description_jeux_propose" rows="5" cols="40" maxlength="256"><?= e($jeu->getDescription()) ?></textarea>

            <label for="configuration_minimal_propose">Configuration minimale</label>
            <input type="text" id="configuration_minimal_propose" name="configuration_minimal_propose" maxlength="256" value="<?= e($jeu->getConfig_minimal()) ?>">

            <label for="configuration_requise_propose">Configuration recommandée</label>
            <input type="text" id="configuration_requise_propose" name="configuration_requise_propose" maxlength="256" value="<?= e($jeu->getConfig_requise()) ?>">

            <button type="submit">Envoyer la demande</button>
            <a href="index.php?module=jeux&amp;route=detail&amp;id_jeux=<?= $jeu->getId() ?>">Retour</a>
        </form>
        <?php
        $this->afficherPage('Signaler une erreur');
    }

    public function afficherDetail(Demande $demande , bool $peutTraiter , array $menu , array $studios = []): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Demande n°<?= $demande->getId() ?></h1>
        <section>
            <p>Type : <?= e($this->libelleType($demande->getType())) ?></p>
            <p>Statut : <?= e($this->libelleStatut($demande->getStatut())) ?></p>
            <p>Demandé par : <?= e($demande->getNom_utilisateur()) ?></p>
            <p>Date : <?= e($demande->getDate()) ?></p>
            <?php if($demande->getId_jeux() !== null){ ?>
                <p>Jeu concerné : <a href="index.php?module=jeux&amp;route=detail&amp;id_jeux=<?= $demande->getId_jeux() ?>"><?= e($demande->getNom_jeux()) ?></a></p>
            <?php } ?>
            <?php if($demande->getDescription() !== ''){ ?>
                <p>Message : <?= e($demande->getDescription()) ?></p>
            <?php } ?>
        </section>
        <section>
            <h2>Informations proposées</h2>
            <p>Nom : <?= e($demande->getNom_propose()) ?></p>
            <p>Description : <?= e($demande->getDescription_propose()) ?></p>
            <p>Configuration minimale : <?= e($demande->getConfig_minimal_propose()) ?></p>
            <p>Configuration recommandée : <?= e($demande->getConfig_requise_propose()) ?></p>
            <?php if($demande->getType() === 'ajout'){ ?>
                <?php
                $logo = $demande->getLogo_propose();
                $valide = preg_match('~\Aimages/[a-f0-9]{32}.(png|jpg|svg)\z~',$logo) === 1;
                if($valide && is_file(__DIR__ . '/../../../data/' . $logo)){ ?>
                    <p>Logo :<br><img src="<?= e('../data/' . $logo) ?>" alt="logo proposé" width="180"></p>
                <?php }else{ ?>
                    <p>Logo indisponible</p>
                <?php } ?>
                <p>Studio(s) développeur :</p>
                <ul>
                    <?php foreach($studios as $studio){ ?>
                        <li><?= e($studio->getNomStudio()) ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </section>
        <?php
        if($peutTraiter){
            ?>
            <form action="index.php?module=demande&amp;route=accepter" method="post">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <input type="hidden" name="id_demande" value="<?= $demande->getId() ?>">
                <button type="submit">Accepter</button>
            </form>
            <form action="index.php?module=demande&amp;route=refuser" method="post">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <input type="hidden" name="id_demande" value="<?= $demande->getId() ?>">
                <button type="submit">Refuser</button>
            </form>
            <?php
        }
        $this->afficherPage('Demande n°' . $demande->getId());
    }

    public function afficherListeAdmin(array $demandes , string $statut , array $menu): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Demandes</h1>
        <p>
            <?php
            foreach(Demande::STATUTS as $s){
                if($s === $statut){
                    echo '<strong>' . e($this->libelleStatut($s)) . '</strong> ';
                }else{
                    echo '<a href="index.php?module=demande&amp;route=liste_admin&amp;statut=' . e($s) . '">' . e($this->libelleStatut($s)) . '</a> ';
                }
            }
            ?>
        </p>
        <?php
        if(count($demandes) === 0){
            echo '<p>Aucune demande.</p>';
        }else{
            $this->afficherTableau($demandes , true);
        }
        $this->afficherPage('Demandes à traiter');
    }

    public function afficherNotifications(array $notifications , array $menu): void{
        $this->debutContenu();
        $this->afficherMenu($menu);
        ?>
        <h1>Notifications</h1>
        <?php
        if(count($notifications) === 0){
            echo '<p>Aucune notification.</p>';
        }
        foreach($notifications as $notification){
            ?>
            <section>
                <p>
                    <?php if((int) $notification["lue"] === 0){ ?><strong>Nouveau</strong> <?php } ?>
                    <?= e($notification["date_notif_demande"]) ?> -
                    <?= e($notification["description_notif_demande"]) ?>
                    <a href="index.php?module=demande&amp;route=detail&amp;id_demande=<?= (int) $notification["id_demande"] ?>">Voir</a>
                </p>
            </section>
            <?php
        }
        $this->afficherPage('Notifications');
    }



    private function afficherMenu(array $menu): void{
        ?>
        <p>
            <a href="index.php?module=demande&amp;route=mes_demandes">Mes demandes</a> |
            <a href="index.php?module=demande&amp;route=formulaire_ajout">Demander l'ajout d'un jeu</a> |
            <a href="index.php?module=demande&amp;route=notifications">Notifications (<?= (int) $menu["notifications"] ?>)</a>
            <?php if($menu["admin"]){ ?>
                | <a href="index.php?module=demande&amp;route=liste_admin">Demandes à traiter</a>
            <?php } ?>
        </p>
        <?php
    }

    private function afficherTableau(array $demandes , bool $admin): void{
        ?>
        <table>
            <tr>
                <th>Titre du jeu</th>
                <th>Type</th>
                <?php if($admin){ ?><th>Suggéré par</th><?php } ?>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
            <?php foreach($demandes as $demande){ ?>
                <tr>
                    <td><?= e($demande->getTitre()) ?></td>
                    <td><?= e($this->libelleType($demande->getType())) ?></td>
                    <?php if($admin){ ?><td><?= e($demande->getNom_utilisateur()) ?></td><?php } ?>
                    <td><?= e($demande->getDate()) ?></td>
                    <td><?= e($this->libelleStatut($demande->getStatut())) ?></td>
                    <td><a href="index.php?module=demande&amp;route=detail&amp;id_demande=<?= $demande->getId() ?>">Voir</a></td>
                </tr>
            <?php } ?>
        </table>
        <?php
    }

    private function libelleStatut(string $statut): string{
        if($statut === 'acceptee'){
            return 'Acceptée';
        }
        if($statut === 'refusee'){
            return 'Refusée';
        }
        return 'En cours';
    }

    private function libelleType(string $type): string{
        if($type === 'ajout'){
            return 'Ajout de jeu';
        }
        return 'Modification de fiche';
    }

}
