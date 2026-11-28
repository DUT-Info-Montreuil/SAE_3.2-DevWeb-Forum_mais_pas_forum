<?php


require_once __DIR__ . '/Xss.php';
require_once __DIR__ . '/Autorisation.php';

class Template
{
    public static function afficher(string $titre, string $contenu, array $contexte = []): void
    {
        $idUtilisateur = $_SESSION['id_utilisateur'] ?? null;
        $utilisateur = null;

        if ($idUtilisateur !== null) {
            $utilisateurRepository = new UtilisateurRepository();
            $utilisateur = $utilisateurRepository->findById((int)$idUtilisateur);

            $contexte['connecte'] = $utilisateur !== null;
        }

        require __DIR__ . '/templates/page.php';
    }
}