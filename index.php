<?php
// index.php

// 1. Chargement des classes (Autoload manuel simple pour le TP)
require_once 'src/Utils/MockFramework.php';
require_once 'src/Utils/Security.php';
require_once 'src/Model/Utilisateur.php';
require_once 'src/Model/Eleve.php';
require_once 'src/Model/Avis.php';
require_once 'src/Model/PdoEasy2Drive.php';
require_once 'src/Controller/AvisEleveController.php';
require_once 'src/Controller/AvisModerateurController.php';

// 2. Initialisation des services
$pdo = new PdoEasy2Drive();
$security = new Security();

// 3. Simulation de l'utilisateur connecté (Bouchon)
// On imagine que Mathieu Lefranc (ID 1) est connecté
// Cette partie est nécessaire car le code du sujet utilise $security->getUser()
$eleveConnecte = new Eleve("Lefranc", "Mathieu", "mathieu@test.fr", "123456789012");
$eleveConnecte->setId(1);
// Pour tester la logique "3 avis max" (Mission C1), vous pouvez pré-remplir des avis ici :
// $eleveConnecte->addUnAvis(new Avis(1, "Test", "2022-01-01", false, false));
$security->setUser($eleveConnecte);

// 4. Routing simple (Aiguillage)
// On regarde le paramètre ?page= dans l'URL
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'avis-eleve':
        // Mission C1 : Saisie d'avis
        $controller = new AvisEleveController();
        $response = $controller->monAvis($pdo, $security);
        $response->send();
        break;

    case 'moderation':
        // Mission C2 : Tableau de bord modérateur
        $controller = new AvisModerateurController();
        $response = $controller->listeAvis($pdo);
        $response->send();
        break;

    case 'home':
    default:
        echo "<h1>Bienvenue sur Easy2Drive</h1>";
        echo "<ul>";
        echo "<li><a href='index.php?page=avis-eleve'>Espace Élève : Déposer un avis (Mission C1)</a></li>";
        echo "<li><a href='index.php?page=moderation'>Espace Modérateur : Valider les avis (Mission C2)</a></li>";
        echo "</ul>";
        break;
}