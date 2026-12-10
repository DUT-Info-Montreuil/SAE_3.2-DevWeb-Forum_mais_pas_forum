
<?php
require_once __DIR__ . '/../Xss.php';
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">

    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" >-->

    <title><?= e($titre) ?></title><?php // comme sa va etre appeler dans Template titre et contenue seront connus , donner via le constructeur de template ?>

    <!-- Required meta tags
https://getbootstrap.com/docs/6.0/layout/grid/
https://getbootstrap.com/docs/4.6/components/badge/
https://www.youtube.com/watch?v=AhrqLEP3YGY
    -->

        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="/~bkoftikouassi/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/General.css">

    <link
            href="https://fonts.googleapis.com/icon?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Round|Material+Icons+Sharp|Material+Icons+Two+Tone"
            rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
            href="https://fonts.googleapis.com/css2?family=Foldit:wght@100;200;300;400;500;600;700;800;900&display=swap"
            rel="stylesheet"
    />

</head>
<body class="taille">

<?php require __DIR__ . '/entete.php'; ?>
<main >
    <?= $contenu ?>
</main>
<?php require __DIR__ . '/pied.php'; ?>
<script src="js/jquery-4.1.0.min.js"></script>
<script src="js/jeux.js"></script>
<script src="js/discussion.js"></script>

</body>
</html>