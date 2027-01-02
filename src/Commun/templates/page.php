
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

    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"><!--  icone -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script><!-- popper c pour bootstrap -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/General.css">
    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/Message.css">
    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/Discussion.css">
    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/Footer.css">
    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/ConnexionInscription.css">
    <link rel="stylesheet" href="/~claigle/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/Studio.css">


    <!-- a david -->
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
