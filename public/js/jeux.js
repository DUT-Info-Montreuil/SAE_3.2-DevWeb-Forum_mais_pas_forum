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
            $carte.append($('<img width="64" height="64">')
                .attr('src', '/SAE_3.2-DevWeb-Forum_mais_pas_forum/data/' + jeu.logo)
                .attr('alt', 'Logo de ' + jeu.nom));
            $carte.append($('<h2>').text(jeu.nom));
            $carte.append($('<p class="genres">').text(jeu.genres));
            $carte.append($('<p class="description">').text(jeu.description));
            $liste.append($carte);
        });
    }

    function rechercher() {
        const q = $champ.val().trim();
        $etat.text('Recherche en cours...');

        if (derniereRequete) derniereRequete.abort();

        derniereRequete = $.ajax({
            url: 'ajax.php',
            method: 'GET',
            dataType: 'json',
            data: { module: 'jeux', route: 'rechercher', q: q }
        }).done(function (data) {
            afficher(data.jeux);
            $etat.text(data.jeux.length + ' jeu(x) trouvé(s)');
        }).fail(function (xhr, statut) {
            if (statut === 'abort') return;
            let msg = 'Erreur lors de la recherche';
            if (xhr.responseJSON && xhr.responseJSON.erreur) msg = xhr.responseJSON.erreur;
            $etat.text(msg);
        });
    }
    $champ.on('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(rechercher, 250);
    });
});