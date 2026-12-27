<?php

require_once __DIR__ . '/../Utilisateur/Model/UtilisateurRepository.php';

class Autorisations
{


// on attend d'avoir les noms des actions qu'on va choisir
//
//
//exemple des TP
    public static function peut(int $role, string $module, string $action): bool
    {
        $roles = [1, 2];

        if (!in_array($role, $roles, true)) {// 1(admin) ou 2(Utilisateur)
            return false;
        }
        $modules = ['jeux', 'studio', 'utilisateur','discussion' , 'profile'];//module qui existe

        if (!in_array($module, $modules, true)) {//s'il est pas dans la liste
            return false;
        }
//        if ($module === 'utilisateur' && $action === 'roles') { voir si on fait une gestion des roles
//            return $role === 1;
//        }
        $lectures = ['liste', 'detail','creerDiscussion'];
        if (in_array($action, $lectures, true)) {// tout le monde peut faire sa
            return true;
        }
        $ecritures = ['ajouter','creerStudio', 'modifier', 'supprimer','formulaire_modification','formulaire_ajout'];

        if (in_array($action, $ecritures, true)) {//actions d'ecritures que pour id_role = 1
            return $role === 1;
        }

        return false;
    }

}