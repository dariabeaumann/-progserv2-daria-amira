<?php

/** @var array $traductions */
/** @var string $lang */
require_once __DIR__ . '/../init.php';

// Page réservée aux admins : sinon la page s'arrête ici
Auth::exigerAdmin();

$repository = new UtilisateurRepository();
$utilisateurs = $repository->findAll();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['nav_admin']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['admin_titre']) ?></h1>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th><?= htmlspecialchars($traductions['label_pseudo']) ?></th>
            <th><?= htmlspecialchars($traductions['label_email']) ?></th>
            <th><?= htmlspecialchars($traductions['label_role']) ?></th>
            <th><?= htmlspecialchars($traductions['colonne_date']) ?></th>
        </tr>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars((string) $u->getId()) ?></td>
                <td><?= htmlspecialchars($u->getPseudo()) ?></td>
                <td><?= htmlspecialchars($u->getEmail()) ?></td>
                <td><?= htmlspecialchars($u->getRole()) ?></td>
                <td><?= htmlspecialchars($u->getDateCreation()) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a></p>
</body>

</html>
