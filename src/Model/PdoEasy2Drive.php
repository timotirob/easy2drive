<?php
require_once 'Avis.php';
require_once 'Eleve.php';

class PdoEasy2Drive
{
    public static $monPdo;

    public function __construct() {
        try {
            // Adaptez ici vos identifiants locaux (root/root ou root/vide)
            self::$monPdo = new PDO('mysql:host=localhost;dbname=BD_EASY;charset=utf8', 'root', '');
            self::$monPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (Exception $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }

    public function getLesElevesNonModeres(): array
    {
        // Code fourni dans le sujet C5
        $req = "select Eleve.idUtilisateur as id, nom, prenom, email, neph 
                from Eleve join Utilisateur on Eleve.idUtilisateur=Utilisateur.id";

        $res = PdoEasy2Drive::$monPdo->prepare($req);
        $res->execute();
        $lesEleves = $res->fetchAll(PDO::FETCH_ASSOC);
        $tabEleve=[];

        foreach($lesEleves as $unEleve) {
            $req = "select * from avis where idEleve=:id and modere=0";
            $res = PdoEasy2Drive::$monPdo->prepare($req);
            $res->bindParam(':id', $unEleve['id']);
            $res->execute();
            $lesAvis = $res->fetchAll(PDO::FETCH_ASSOC);
            $tabAvis = [];

            foreach($lesAvis as $unAvis) {
                $objAvis = new Avis($unAvis['id'], $unAvis['contenu'],
                    $unAvis['dateDepot'], $unAvis['publie'],
                    $unAvis['modere']);
                $tabAvis[]=$objAvis;
            }

            if (!empty($tabAvis)) {
                $eleveObj = new Eleve($unEleve['nom'], $unEleve['prenom'],
                    $unEleve['email'], $unEleve['neph'], $tabAvis);
                $eleveObj->setId($unEleve['id']);
                $tabEleve[] = $eleveObj;
            }
        }
        return $tabEleve;
    }

    public function insertUnAvis(Avis $unAvis)
    {
        // FAILLE SQL ICI (Sujet C1.3)
        $publie = $unAvis->getPublie() ? 1 : 0;
        $modere = $unAvis->getModere() ? 1 : 0;

        // Concaténation volontairement vulnérable
        $req = "insert into avis(contenu,dateDepot,publie, modere, idEleve) values('" .
            $unAvis->getContenu() . "',now()," . $publie . "," .
            $modere . "," . $unAvis->getLEleve()->getId() . ")" ;

        PdoEasy2Drive::$monPdo->exec($req);
    }

    // QUESTION C2.1 : Méthode à compléter par l'étudiant
    public function getDoublonMail($unEmail): bool
    {
        /* À compléter sur votre copie */
        return false;
    }
}
?>