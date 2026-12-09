<?php

/** @var array $traductions */
/** @var string $lang */
// Menu commun à toutes les pages (à inclure juste après <body>)
$utilisateurMenu = Auth::utilisateur();
?>
<nav>
    <a class="logo" href="index.php">What's Your Kitty ?</a>

    <a href="index.php"><?= htmlspecialchars($traductions['nav_accueil']) ?></a>
    <a href="kitties.php"><?= htmlspecialchars($traductions['nav_kitties']) ?></a>
    <a href="quiz.php"><?= htmlspecialchars($traductions['nav_quiz']) ?></a>

    <?php if ($utilisateurMenu === null): ?>
        <a href="connexion.php"><?= htmlspecialchars($traductions['nav_connexion']) ?></a>
        <a href="inscription.php"><?= htmlspecialchars($traductions['nav_inscription']) ?></a>
    <?php else: ?>
        <a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a>
        <a href="historique.php"><?= htmlspecialchars($traductions['nav_historique']) ?></a>
        <?php if ($utilisateurMenu->estAdmin()): ?>
            <a href="admin.php"><?= htmlspecialchars($traductions['nav_admin']) ?></a>
        <?php endif; ?>
        <form action="deconnexion.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <button type="submit"><?= htmlspecialchars($traductions['nav_deconnexion']) ?></button>
        </form>
    <?php endif; ?>

    <form method="POST" class="langue">
        <select name="language">
            <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>Français</option>
            <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
        </select>
        <button type="submit">OK</button>
    </form>
</nav>
<hr>
