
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
