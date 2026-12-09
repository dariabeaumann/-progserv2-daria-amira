<?php

/** @var array $traductions */
/** @var string $lang */
require_once __DIR__ . '/../init.php';

// Page privée : si on n'est pas connecté, on est renvoyé vers la connexion
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['profil_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['profil_titre']) ?></h1>

    <p><?= htmlspecialchars($traductions['profil_bonjour']) ?> <?= htmlspecialchars($utilisateur->getPseudo()) ?> !</p>

    <ul>
        <li><?= htmlspecialchars($traductions['label_pseudo']) ?> <?= htmlspecialchars($utilisateur->getPseudo()) ?></li>
        <li><?= htmlspecialchars($traductions['label_email']) ?> <?= htmlspecialchars($utilisateur->getEmail()) ?></li>
        <li>
            <?= htmlspecialchars($traductions['label_role']) ?>
            <?= htmlspecialchars($utilisateur->estAdmin() ? $traductions['role_admin'] : $traductions['role_user']) ?>
        </li>
        <li><?= htmlspecialchars($traductions['label_langue']) ?> <?= htmlspecialchars($utilisateur->getLangue()) ?></li>
    </ul>

    <?php if ($utilisateur->estAdmin()): ?>
        <p><a href="admin.php"><?= htmlspecialchars($traductions['nav_admin']) ?></a></p>
    <?php endif; ?>

    <p><a href="profil_modifier.php"><?= htmlspecialchars($traductions['nav_modifier_profil']) ?></a></p>
    <p><a href="quiz.php"><?= htmlspecialchars($traductions['nav_quiz']) ?></a></p>
    <p><a href="historique.php"><?= htmlspecialchars($traductions['nav_historique']) ?></a></p>

    <form action="deconnexion.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <button type="submit"><?= htmlspecialchars($traductions['nav_deconnexion']) ?></button>
    </form>

    <p><a href="index.php"><?= htmlspecialchars($traductions['nav_accueil']) ?></a></p>
</body>

</html>
