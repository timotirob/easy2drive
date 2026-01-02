<?php
use PHPUnit\Framework\TestCase;

// On inclut le fichier contenant la fonction à tester
require_once __DIR__ . '/../src/Utils/Security.php';

class SecurityTest extends TestCase
{
    // Fonction de test fournie dans le Document A7
    public function testVerifPassword()
    {
        // Cas 1 : Trop court, pas de majuscule/chiffre suffisant
        // Attendu : false (car score < 6 avec l'ancien algo, ou < 10 avec le nouveau)
        $this->assertSame(false, verifPassword("Qam3"));

        // Cas 2 : Long mais pas assez complexe
        $this->assertSame(false, verifPassword("qamQdVDbdAbc"));

        // Cas 3 : Complexe mais pas de majuscule
        $this->assertSame(false, verifPassword("qamqdvdbabc3"));

        // Cas 4 : Complexe mais pas de minuscule
        $this->assertSame(false, verifPassword("QAMQDVDBABC3"));

        // Cas 5 : Valide (Ancien système : > 6 points)
        // Note : L'étudiant devra modifier ce test car avec la nouvelle règle (10 pts),
        // ce mot de passe pourrait ne plus passer ou nécessiter des ajustements.
        $this->assertSame(true, verifPassword("qamQdVD3"));
    }
}