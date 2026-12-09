<?php

require_once __DIR__ . '/../init.php';

$repository = new KittyRepository();
$kitties = $repository->findAll();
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
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['titre_kitties']) ?></h1>

    <?php if (empty($kitties)): ?>
        <p><?= htmlspecialchars($traductions['aucune_kitty']) ?></p>
    <?php else: ?>
        <?php foreach ($kitties as $kitty): ?>
            <section>
                <h2><?= htmlspecialchars($kitty->getNom($lang)) ?></h2>
                <p><?= htmlspecialchars($kitty->getDescription($lang) ?? '') ?></p>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
