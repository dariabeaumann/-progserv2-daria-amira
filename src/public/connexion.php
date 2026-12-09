<?php

require_once __DIR__ . '/../init.php';

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jeton = (string) ($_POST['csrf_token'] ?? '');
    $email = trim((string) ($_POST['email'] ?? ''));
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

    if (!Csrf::verifier($jeton)) {
        $erreur = $traductions['erreur_formulaire'];
    } else {
        $repository = new UtilisateurRepository();
        $utilisateur = $repository->findByEmail($email);

        // password_verify compare le mot de passe tapé avec le hash de la base
        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur->getMotDePasseHash())) {
            Auth::connecter($utilisateur);
            header('Location: profil.php');
            exit;
        }

        // Même message si l'e-mail n'existe pas ou si le mot de passe est faux
        $erreur = $traductions['erreur_connexion'];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['connexion_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['connexion_titre']) ?></h1>

    <?php if ($erreur !== ''): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form action="connexion.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">

        <label for="email"><?= htmlspecialchars($traductions['label_email']) ?></label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br><br>

        <label for="mot_de_passe"><?= htmlspecialchars($traductions['label_mdp']) ?></label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required><br><br>

        <button type="submit"><?= htmlspecialchars($traductions['bouton_connexion']) ?></button>
    </form>

    <p><a href="inscription.php"><?= htmlspecialchars($traductions['lien_inscription']) ?></a></p>
    <p><a href="index.php"><?= htmlspecialchars($traductions['nav_accueil']) ?></a></p>
</body>

</html>
