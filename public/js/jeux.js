$(function () {

    $('#formulaire-jeux').on('submit', function (event) {
        if ($('input[name="id_studio[]"]:checked').length === 0) {//https://api.jquery.com/checked-selector/
            event.preventDefault();// si qq veut voire sque sa fait https://developer.mozilla.org/fr/docs/Web/API/Event/preventDefault
            $('#erreur-studio').text(' sélectionner 1 studio');
            $('#id_studio').focus();// l'id a surveiller
        }
        else if ($('input[name="id_genre[]"]:checked').length === 0) {
            event.preventDefault();
            $('#erreur-genre').text(' sélectionner 1 genre minimum');
            $('#id_genre').focus();
        } else{
            $('#erreur-studio').text('');
            $('#erreur-genre').text('');//affiche rien pour pas géner
        }
    });
});

$(function () {
    const $champ = $('#recherche-jeux');
    if ($champ.length === 0) return;

    const $tri = $('#tri-jeux');
    const $liste = $('#catalogue-jeux');
    const catalogueInitial = $liste.html();
    const $etat = $('#etat-recherche');
    let minuteur = null;
    let derniereRequete = null;

    function afficher(jeux) {
        $liste.empty();
        if (jeux.length === 0) {
            $liste.append($('<p>').text('Aucun jeu trouvé.'));
            return;
        }
        const $row = $('<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">');
        jeux.forEach(function (jeu) {
            const href = 'index.php?module=jeux&route=detail&id_jeux=' + encodeURIComponent(jeu.id);

            const $col = $('<div class="col">');

            const $carte = $('<article id="miniDeplacementJeux" class="card h-100">');
            $carte.append($('<a>').attr('href', href).append(
                $('<img class="card-img-top jeu-image" width="64" height="64">')
                    .attr('src', '../data/' + jeu.logo)
                    .attr('alt', 'Voir le jeu ' + jeu.nom)
            ));
            const $corps = $('<div class="card-body">');
            $corps.append($('<h2 class="card-title">').append($('<a>').text(jeu.nom)));
            $corps.append($('<p class="card-text">').text(jeu.genres));
            $corps.append($('<p class="card-text">').text(jeu.description));

            const note = (jeu.note_moyenne === null)
                ? 'Pas encore noté'
                : 'Note : ' + jeu.note_moyenne + '/5 (' + jeu.nb_avis + ' avis)';
            $corps.append($('<p class="card-text">').text(note + ' | Visiteurs : ' + jeu.visiteurs));

            $carte.append($corps);
            $col.append($carte);
            $row.append($col);
        });
        $liste.append($row);
    }

    function rechercher() {
        const q = $champ.val().trim();
        const tri = $tri.val();

        if (derniereRequete) {
            derniereRequete.abort();
            derniereRequete = null;
        }

        if (q === '' && tri === 'nom') {
            $liste.html(catalogueInitial);
            $etat.text('');
            return;
        }
        $etat.text(q === '' ? '' : 'Recherche en cours...');

        derniereRequete = $.ajax({
            url: 'Ajax.php',
            method: 'GET',
            dataType: 'json',
            data: {
                module: 'jeux',
                route: 'rechercher',
                q: q,
                tri: tri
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