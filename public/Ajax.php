<?php
ini_set('display_errors', '0');
session_start();
require_once __DIR__ . '/../src/Commun/Json.php';

try {
    $module = $_GET['module'] ?? null;
    if (!is_string($module)) {
        Json::repondre(['erreur' => 'Module invalide'], 400);
    }

    if ($module === 'jeux') {
        require_once __DIR__ . '/../src/CatalogueJeux/Controller/CatalogueJeuxAjaxController.php';
        require_once __DIR__ . '/../src/CatalogueJeux/CatalogueJeuxAjaxRouteur.php';
        $routeur = new CatalogueJeuxAjaxRouteur(new CatalogueJeuxAjaxController());
        $routeur->router();
    } else {
        Json::repondre(['erreur' => 'Module inconnu'], 404);
    }
} catch (Throwable $e) {
    error_log((string) $e);
    Json::repondre(['erreur' => 'Erreur interne'], 500);
}