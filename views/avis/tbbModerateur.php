<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modération des Avis</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        .icon-ok { color: #82C91E; }
        .icon-warn { color: #eb3b5a; }
        .icon-question { color: #4b6584; }
    </style>
</head>
<body class="container-fluid mt-4">

<h3>Tableau de bord - Modération des Avis</h3>

<table class="table table-striped table-hover mt-3">
    <thead class="thead-light">
    <tr>
        <th>ID Avis</th>
        <th>Élève</th>
        <th>Avis élève</th>
        <th>Nb refus</th>
        <th>Neph</th>
        <th>Doublon Mail (Q. C2)</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($lesAvisAModerer)): ?>
        <tr>
            <td colspan="7" class="text-center">Aucun avis à modérer pour le moment.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($lesAvisAModerer as $ligne): ?>
            <?php
            $avis = $ligne['avis'];
            // On sécurise l'affichage contre les failles XSS
            $contenu = htmlspecialchars($avis->getContenu());
            $identite = htmlspecialchars($ligne['leEleve']);
            ?>
            <tr>
                <td><strong><?= $avis->getId() ?></strong></td>
                <td><?= $identite ?></td>
                <td><?= $contenu ?></td>
                <td class="text-center"><?= $ligne['nbRefus'] ?></td>

                <td class="text-center h4">
                    <?php if ($ligne['pasDeNeph']): ?>
                        <i class="fas fa-exclamation-triangle icon-warn" title="Pas de NEPH"></i>
                    <?php else: ?>
                        <i class="fas fa-check icon-ok" title="NEPH OK"></i>
                    <?php endif; ?>
                </td>

                <td class="text-center h4">
                    <?php
                    // Cette clé n'existe pas tant que la Question C2.2 n'a pas été traitée
                    if (isset($ligne['doublonMail'])):
                        if ($ligne['doublonMail']): ?>
                            <i class="fas fa-user-friends icon-warn" title="Doublon détecté !"></i>
                        <?php else: ?>
                            <i class="fas fa-check icon-ok" title="Mail unique"></i>
                        <?php endif;
                    else: ?>
                        <span class="badge badge-secondary">À coder</span>
                    <?php endif; ?>
                </td>

                <td>
                    <button class="btn btn-sm btn-success"><i class="fas fa-envelope"></i> Publier</button>
                    <button class="btn btn-sm btn-danger"><i class="fas fa-ban"></i> Rejeter</button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>