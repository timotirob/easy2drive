<?php

// Document A5
function verifPassword($mdp)
{
    $points_total = 6;
    $longueur = strlen($mdp);
    $points_long = 0;
    $points_comp = 0;

    if ($longueur >= 8) {
        $points_long = 1;
    }
    if (preg_match("/[a-z]/", $mdp)) {
        $points_comp++;
    }
    if (preg_match("/[A-Z]/", $mdp)) {
        $points_comp = $points_comp + 2;
    }
    if (preg_match("/[0-9]/", $mdp)) {
        $points_comp = $points_comp + 3;
    }

    $resultat = $points_long * $points_comp;
    return ($points_total == $resultat);
}
