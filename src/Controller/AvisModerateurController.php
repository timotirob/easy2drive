<?php
require_once __DIR__ . '/../Utils/MockFramework.php';

class AvisModerateurController extends AbstractController {

    public function listeAvis(PdoEasy2Drive $PdoEasy2Drive): Response
    {
        $lesEleves = $PdoEasy2Drive->getLesElevesNonModeres();
        $tabDernierAvisParEleve = [];

        foreach($lesEleves as $unEleve) {
            if ($unEleve->getNeph() == null) {
                $pasDeNeph = true;
            } else {
                $pasDeNeph = false;
            }

            // QUESTION C2.2 : À compléter
            // Calculer $doublonMail ici

            $tabDernierAvisParEleve[] = [
                'leEleve' => $unEleve->getIdentite(),
                'avis' => $unEleve->getDernierAvis(),
                'nbRefus' => $unEleve->getNbAvisRefuse(),
                'pasDeNeph' => $pasDeNeph
                // Ajouter 'doublonMail' ici
            ];
        }

        return $this->render(
            'avis/tbbModerateur.html.twig',
            ['lesAvisAModerer' => $tabDernierAvisParEleve]
        );
    }
}
?>