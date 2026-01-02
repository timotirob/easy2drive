<?php
class Utilisateur
{
    protected int $id;
    protected string $email;
    protected string $nom;
    protected string $prenom;
    protected ?string $neph = null;

    public function __construct($nom = "", $prenom = "", $email = "", $neph = null) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->neph = $neph;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id) { $this->id = $id; }
    public function getEmail(): string { return $this->email; }
    public function getIdentite(): string { return $this->nom . " " . $this->prenom; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getNeph(): ?string { return $this->neph; }
}
?>