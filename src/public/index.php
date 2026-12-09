<?php

/** @var array $traductions */
/** @var string $lang */
require_once __DIR__ . '/../init.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . '/../menu.php'; ?>

    <h1>What's Your Kitty ?</h1>
    <p><?= htmlspecialchars($traductions['accueil_intro']) ?></p>

    <p>
        <a class="bouton" href="quiz.php"><?= htmlspecialchars($traductions['accueil_bouton']) ?></a>
        <a class="bouton-clair" href="kitties.php"><?= htmlspecialchars($traductions['accueil_voir_kitties']) ?></a>
    </p>
</body>

</html>
