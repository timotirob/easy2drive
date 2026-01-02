<?php
require_once 'Utilisateur.php';

class Eleve extends Utilisateur
{
    private array $lesAvis = [];
    private int $nbAvisRefuse = 0;

    public function __construct($nom="", $prenom="", $email="", $neph=null, $lesAvis=[]) {
        parent::__construct($nom, $prenom, $email, $neph);
        $this->lesAvis = $lesAvis;
    }

    public function getLesAvis(): array { return $this->lesAvis; }

    public function getDernierAvis(): ?Avis {
        if (empty($this->lesAvis)) return null;
        return end($this->lesAvis);
    }

    public function getNbAvisRefuse(): int { return $this->nbAvisRefuse; }

    // QUESTION C1.1 : Méthode à compléter par l'étudiant
    public function getNbMaxAvisAtteint(): bool
    {
        /* À compléter sur votre copie */
        return false; // Bouchon
    }

    public function addUnAvis(Avis $unAvis): void
    {
        $this->lesAvis[] = $unAvis;
        $unAvis->setLEleve($this);
    }
}
?>