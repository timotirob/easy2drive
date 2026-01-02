<?php
require_once __DIR__ . '/../Utils/MockFramework.php';

class AvisEleveController extends AbstractController
{
    public function monAvis(PdoEasy2Drive $PdoEasy2Drive, Security $security): Response
    {
        $user = $security->getUser();

        // QUESTION C1.2 : Condition à compléter
        if ( false /* À compléter sur votre copie */ ) {
            return $this->redirectToRoute('home');
        } else {
            if (isset($_POST['btnSubmit'])) {
                $unNouvelAvis = new Avis();
                $unNouvelAvis->setContenu($_POST['txtContenu']); // Injection possible ici
                $unNouvelAvis->setModere(false);
                $unNouvelAvis->setPublie(false);

                $user->addUnAvis($unNouvelAvis);
                $PdoEasy2Drive->insertUnAvis($unNouvelAvis);

                return $this->redirectToRoute('home');
            } else {
                return $this->render('avis/formAvis.html.twig');
            }
        }
    }
}
?>