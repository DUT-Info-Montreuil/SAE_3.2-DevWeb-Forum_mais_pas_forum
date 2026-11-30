$(function () {

    $('#formulaire-jeux').on('submit', function (event) {
        const studios = $('input[name="id_studio[]"]:checked');
        if (studios.length === 0) {//si - de 1 studio est choisie bah sa empeche de quitter le formulaire
            event.preventDefault();// si qq veut voire sque sa fait https://developer.mozilla.org/fr/docs/Web/API/Event/preventDefault
            $('#erreur-studio').text(
                ' sélectionner 1 studio minimum'
            );
            $('input[name="id_studio[]"]').first().focus();// l'id a surveiller
        } else {
            $('#erreur-studio').text('');//affiche rien pour pas géner
        }
    });
});

$(function () {
    const $champ = $('#recherche-jeux');
    if ($champ.length === 0) return;

    const $tri = $('#tri-jeux');
    const $liste = $('#catalogue-jeux');
    const $etat = $('#etat-recherche');
    let minuteur = null;
    let derniereRequete = null;

    function afficher(jeux) {
        $liste.empty();
        if (jeux.length === 0) {
            $liste.append($('<p>').text('Aucun jeu trouvé.'));
            return;
        }
        jeux.forEach(function (jeu) {
            const $carte = $('<article class="jeu">');
            const $lien = $('<a>').attr('href',
                'index.php?module=jeux&route=detail&id_jeux=' + encodeURIComponent(jeu.id));
            // même chemin que dans la vue PHP (../data/) pour que les images s'affichent pareil
            $lien.append($('<img width="64" height="64">')
                .attr('src', '../data/' + jeu.logo)
                .attr('alt', 'Voir le jeu ' + jeu.nom));
            $carte.append($lien);
            $carte.append($('<h2>').text(jeu.nom));
            $carte.append($('<p class="genres">').text(jeu.genres));
            $carte.append($('<p class="description">').text(jeu.description));
            $carte.append($('<p class="stats">').text(
                'Popularité : ' + jeu.popularite + ' | Vues : ' + jeu.vues + ' | Ventes : ' + jeu.ventes));
            $liste.append($carte);
        });
    }

    function rechercher() {
        $etat.text('Recherche en cours...');

        if (derniereRequete) derniereRequete.abort();

        derniereRequete = $.ajax({
            url: 'Ajax.php',
            method: 'GET',
            dataType: 'json',
            data: {
                module: 'jeux',
                route: 'rechercher',
                q: $champ.val().trim(),
                tri: $tri.val()
            }
        }).done(function (data) {
            afficher(data.jeux);
            $etat.text(data.jeux.length + ' jeu(x) trouvé(s)');
        }).fail(function (xhr, statut) {
            if (statut === 'abort') return;
            let msg = 'Erreur lors de la recherche (' + xhr.status + ')';
            if (xhr.responseJSON && xhr.responseJSON.erreur) msg = xhr.responseJSON.erreur;
            $etat.text(msg);
            console.error(xhr.status, xhr.responseText); // le détail de l'erreur est dans la console F12
        });
    }

    $champ.on('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(rechercher, 250);
    });

    $tri.on('change', rechercher);
});