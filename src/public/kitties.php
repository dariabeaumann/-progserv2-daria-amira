<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../i18n.php';

$repository = new KittyRepository();
$kitties = $repository->findAll();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What's Your Kitty ?</title>
</head>

<body>
    <h1><?= htmlspecialchars($traductions['titre_kitties']) ?></h1>

    <form method="POST">
        <select name="language">
            <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>Français</option>
            <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
        </select>
        <button type="submit">OK</button>
    </form>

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
