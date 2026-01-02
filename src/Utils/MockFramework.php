<?php
class Response {
    private $content;
    public function __construct($content) { $this->content = $content; }
    public function send() { echo $this->content; }
}

class Security {
    private $user;
    public function setUser($user) { $this->user = $user; }
    public function getUser() { return $this->user; }
}

class AbstractController {
    public function render($view, $params = []) {
        extract($params);
        ob_start();

        // Simule le chemin vers les vues
        // On remplace .html.twig par .php pour le TP
        $viewFile = str_replace('.html.twig', '.php', $view);
        $viewPath = __DIR__ . '/../../views/' . $viewFile;

        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "<div class='alert alert-danger'>Erreur : Vue introuvable ($viewPath)</div>";
        }
        return new Response(ob_get_clean());
    }

    // C'EST ICI QUE SE TROUVE LA CORRECTION
    public function redirectToRoute($route) {
        // Détermination de l'URL de destination
        $url = 'index.php'; // Par défaut

        if ($route === 'home') {
            $url = 'index.php?page=home';
        }

        // On crée une réponse HTML qui affiche un succès et redirige après 2 secondes
        $html = '<!DOCTYPE html><html><head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">';
        // Redirection automatique après 2 secondes
        $html .= '<meta http-equiv="refresh" content="2;url=' . $url . '" />';
        $html .= '</head><body class="container mt-5">';

        $html .= '<div class="alert alert-success" role="alert">';
        $html .= '<h4 class="alert-heading">Action effectuée !</h4>';
        $html .= '<p>L\'opération a été réalisée avec succès.</p>';
        $html .= '<hr>';
        $html .= '<p class="mb-0">Redirection vers l\'accueil dans 2 secondes... <a href="'.$url.'">Cliquez ici si rien ne se passe</a>.</p>';
        $html .= '</div>';

        $html .= '</body></html>';

        return new Response($html);
    }
}
?>