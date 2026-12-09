<?php

require_once __DIR__ . '/../init.php';

// Page privée : il faut être connecté
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();
$tentatives = (new TentativeRepository())->findByUtilisateur($utilisateur->getId());

// On range les Kitty par id pour retrouver leur nom facilement
$kitties = [];
foreach ((new KittyRepository())->findAll() as $kitty) {
    $kitties[$kitty->getId()] = $kitty;
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['historique_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['historique_titre']) ?></h1>

    <?php if (empty($tentatives)): ?>
        <p><?= htmlspecialchars($traductions['historique_vide']) ?></p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th><?= htmlspecialchars($traductions['colonne_quiz_date']) ?></th>
                <th><?= htmlspecialchars($traductions['colonne_kitty']) ?></th>
                <th></th>
            </tr>
            <?php foreach ($tentatives as $tentative): ?>
                <tr>
                    <td><?= htmlspecialchars($tentative->getDateHeure()) ?></td>
                    <td><?= htmlspecialchars($kitties[$tentative->getIdKitty()]->getNom($lang)) ?></td>
                    <td>
                        <a href="resultat.php?id=<?= htmlspecialchars((string) $tentative->getId()) ?>">
                            <?= htmlspecialchars($traductions['lien_voir']) ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="quiz.php"><?= htmlspecialchars($traductions['rejouer']) ?></a></p>
    <p><a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a></p>
</body>

</html>
