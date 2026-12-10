
<?php
require_once __DIR__ . '/../Xss.php';
?>

<!doctype html>
<html lang="fr">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" >

    <!-- Pour laragon !-->
    <link rel="stylesheet" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') ?>/css/style.css">

    <link rel="stylesheet" href="/css/style.css">
    <title><?= e($titre) ?></title><?php // comme sa va etre appeler dans Template titre et contenue seront connus , donner via le constructeur de template ?>
    <link rel="stylesheet" href="/~bkoftikouassi/SAE_3.2-DevWeb-Forum_mais_pas_forum/public/css/General.css">


</head>
<body>
<?php require __DIR__ . '/entete.php'; ?>
<main>
    <?= $contenu ?>
</main>
<?php require __DIR__ . '/pied.php'; ?>
<script src="js/jquery-4.1.0.min.js"></script>
<script src="js/jeux.js"></script>
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" ></script>
</body>
</html>