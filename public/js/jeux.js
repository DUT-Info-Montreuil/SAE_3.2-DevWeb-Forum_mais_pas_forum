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
            const href = 'index.php?module=jeux&route=detail&id_jeux=' + encodeURIComponent(jeu.id);
            const $carte = $('<article class="jeu">');

            $carte.append($('<a>').attr('href', href).append(
                $('<img width="64" height="64">')
                    .attr('src', '../data/' + jeu.logo)
                    .attr('alt', 'Voir le jeu ' + jeu.nom)
            ));
            $carte.append($('<h2>').append($('<a>').text(jeu.nom)));
            $carte.append($('<p class="genres">').text(jeu.genres));
            $carte.append($('<p class="description">').text(jeu.description));

            const note = (jeu.note_moyenne === null)
                ? 'Pas encore noté'
                : 'Note : ' + jeu.note_moyenne + '/5 (' + jeu.nb_avis + ' avis)';
            $carte.append($('<p class="stats">').text(note + ' | Visiteurs : ' + jeu.visiteurs));

            $liste.append($carte);
        });
    }

    function rechercher() {
        const q = $champ.val().trim();
        $etat.text(q === '' ? '' : 'Recherche en cours...');

        if (derniereRequete) derniereRequete.abort();

        derniereRequete = $.ajax({
            url: 'Ajax.php',
            method: 'GET',
            dataType: 'json',
            data: {
                module: 'jeux',
                route: 'rechercher',
                q: q,
                tri: $tri.val()
            }
        }).done(function (data) {
            afficher(data.jeux);
            $etat.text(q === '' ? '' : data.jeux.length + ' jeu(x) trouvé(s)');
        }).fail(function (xhr, statut) {
            if (statut === 'abort') return;
            let msg = 'Erreur lors de la recherche (' + xhr.status + ')';
            if (xhr.responseJSON && xhr.responseJSON.erreur) msg = xhr.responseJSON.erreur;
            $etat.text(msg);
            console.error(xhr.status, xhr.responseText);
        });
    }

    $champ.on('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(rechercher, 250);
    });

    $tri.on('change', rechercher);
});