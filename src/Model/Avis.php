<?php
class Avis
{
    private int $id;
    private string $contenu;
    private $dateDepot;
    private bool $publie;
    private bool $modere;
    private Eleve $lEleve;

    public function __construct($id=0, $contenu="", $dateDepot=null, $publie=false, $modere=false) {
        $this->id = $id;
        $this->contenu = $contenu;
        $this->dateDepot = $dateDepot;
        $this->publie = $publie;
        $this->modere = $modere;
    }

    public function getContenu(): string { return $this->contenu; }
    public function setContenu(string $contenu) { $this->contenu = $contenu; }
    public function setDateDepot($date) { $this->dateDepot = $date; }
    public function getPublie(): bool { return $this->publie; }
    public function setPublie(bool $publie) { $this->publie = $publie; }
    public function getModere(): bool { return $this->modere; }
    public function setModere(bool $modere) { $this->modere = $modere; }
    public function getLEleve(): Eleve { return $this->lEleve; }
    public function setLEleve(Eleve $unEleve): void { $this->lEleve = $unEleve; }
    public function getId(): int { return $this->id; }
}
?>