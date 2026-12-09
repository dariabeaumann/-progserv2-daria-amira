<?php

require_once __DIR__ . '/../init.php';

// Page privée : il faut être connecté
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();

$idTentative = (int) ($_GET['id'] ?? 0);
$tentative = (new TentativeRepository())->findById($idTentative);

// Autorisation : on ne peut voir que SES résultats (un admin peut tout voir)
if ($tentative === null || ($tentative->getIdUtilisateur() !== $utilisateur->getId() && !$utilisateur->estAdmin())) {
    http_response_code(403);
    echo htmlspecialchars($traductions['acces_refuse']);
    exit;
}

$kitty = (new KittyRepository())->findById($tentative->getIdKitty());
$traits = (new TraitRepository())->findAll();

// On range les traits du plus fort au plus faible
$pourcentages = $tentative->getPourcentages();
usort($traits, function (TraitPersonnalite $a, TraitPersonnalite $b) use ($pourcentages) {
    return ($pourcentages[$b->getId()] ?? 0) <=> ($pourcentages[$a->getId()] ?? 0);
});
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['resultat_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['resultat_titre']) ?></h1>

    <section>
        <p><?= htmlspecialchars($traductions['resultat_tu_es']) ?></p>
        <h2><?= htmlspecialchars($kitty->getNom($lang)) ?></h2>
        <p><?= htmlspecialchars($kitty->getDescription($lang) ?? '') ?></p>
    </section>

    <section>
        <h2><?= htmlspecialchars($traductions['resultat_pourcentages']) ?></h2>

        <?php foreach ($traits as $trait): ?>
            <?php $pourcentage = $pourcentages[$trait->getId()] ?? 0; ?>
            <p>
                <?= htmlspecialchars($trait->getNom($lang)) ?> : <?= htmlspecialchars((string) $pourcentage) ?> %
                <br>
                <progress value="<?= htmlspecialchars((string) $pourcentage) ?>" max="100"></progress>
            </p>
        <?php endforeach; ?>
    </section>

    <p><a href="quiz.php"><?= htmlspecialchars($traductions['rejouer']) ?></a></p>
    <p><a href="historique.php"><?= htmlspecialchars($traductions['nav_historique']) ?></a></p>
    <p><a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a></p>
</body>

</html>
