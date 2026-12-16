<?php

require_once __DIR__ . '/../init.php';

// Mêmes règles de validation que pour l'inscription
const PSEUDO_MIN = 2;
const PSEUDO_MAX = 50;
const MOT_DE_PASSE_MIN = 8;
const MOT_DE_PASSE_MAX = 72;

// Page privée
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();
$repository = new UtilisateurRepository();

$messages = [];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verifier((string) ($_POST['csrf_token'] ?? ''))) {
        $erreurs[] = $traductions['erreur_formulaire'];
    } else {
        $action = (string) ($_POST['action'] ?? '');

        // 1. Changer le pseudo et la langue
        if ($action === 'infos') {
            $pseudo = trim((string) ($_POST['pseudo'] ?? ''));
            $langue = (string) ($_POST['langue'] ?? '');

            if (mb_strlen($pseudo) < PSEUDO_MIN || mb_strlen($pseudo) > PSEUDO_MAX) {
                $erreurs[] = $traductions['erreur_pseudo'];
            }
            if (!in_array($langue, LANGUES_AUTORISEES, true)) {
                $erreurs[] = $traductions['erreur_formulaire'];
            }

            if (empty($erreurs)) {
                $repository->modifierProfil($utilisateur->getId(), $pseudo, $langue);
                setcookie(COOKIE_NAME, $langue, time() + COOKIE_DURATION);
                // On recharge la page : le pseudo et la langue sont alors à jour
                header('Location: profil_modifier.php?ok=infos');
                exit;
            }
        }

        // 2. Changer le mot de passe
        if ($action === 'mdp') {
            $actuel = (string) ($_POST['mdp_actuel'] ?? '');
            $nouveau = (string) ($_POST['mdp_nouveau'] ?? '');

            if (!password_verify($actuel, $utilisateur->getMotDePasseHash())) {
                $erreurs[] = $traductions['erreur_mdp_actuel'];
            }
            if (strlen($nouveau) < MOT_DE_PASSE_MIN || strlen($nouveau) > MOT_DE_PASSE_MAX) {
                $erreurs[] = $traductions['erreur_mdp_taille'];
            }

            if (empty($erreurs)) {
                $repository->modifierMotDePasse($utilisateur->getId(), password_hash($nouveau, PASSWORD_DEFAULT));
                header('Location: profil_modifier.php?ok=mdp');
                exit;
            }
        }

        // 3. Supprimer le compte
        if ($action === 'supprimer') {
            $motDePasse = (string) ($_POST['mdp_suppression'] ?? '');

            if (!password_verify($motDePasse, $utilisateur->getMotDePasseHash())) {
                $erreurs[] = $traductions['erreur_mdp_actuel'];
            } elseif ($utilisateur->estAdmin() && $repository->compterAdmins() <= 1) {
                $erreurs[] = $traductions['erreur_dernier_admin'];
            } else {
                $repository->supprimer($utilisateur->getId());
                Auth::deconnecter();
                header('Location: index.php');
                exit;
            }
        }
    }
}

// Message de réussite après une modification
$ok = (string) ($_GET['ok'] ?? '');
if ($ok === 'infos') {
    $messages[] = $traductions['profil_modifie'];
}
if ($ok === 'mdp') {
    $messages[] = $traductions['mdp_modifie'];
}

// On relit l'utilisateur pour afficher ses valeurs à jour
$utilisateur = Auth::utilisateur();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['modifier_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . '/../menu.php'; ?>

    <h1><?= htmlspecialchars($traductions['modifier_titre']) ?></h1>

    <?php foreach ($messages as $message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endforeach; ?>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2><?= htmlspecialchars($traductions['modifier_infos']) ?></h2>
    <form action="profil_modifier.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <input type="hidden" name="action" value="infos">

        <label for="pseudo"><?= htmlspecialchars($traductions['label_pseudo']) ?></label><br>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($utilisateur->getPseudo()) ?>" required><br><br>

        <label for="langue"><?= htmlspecialchars($traductions['label_langue']) ?></label><br>
        <select id="langue" name="langue">
            <option value="fr" <?= $utilisateur->getLangue() === 'fr' ? 'selected' : '' ?>>Français</option>
            <option value="en" <?= $utilisateur->getLangue() === 'en' ? 'selected' : '' ?>>English</option>
        </select><br><br>

        <button type="submit"><?= htmlspecialchars($traductions['bouton_enregistrer']) ?></button>
    </form>

    <h2><?= htmlspecialchars($traductions['mdp_titre']) ?></h2>
    <form action="profil_modifier.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <input type="hidden" name="action" value="mdp">

        <label for="mdp_actuel"><?= htmlspecialchars($traductions['label_mdp_actuel']) ?></label><br>
        <input type="password" id="mdp_actuel" name="mdp_actuel" required><br><br>

        <label for="mdp_nouveau"><?= htmlspecialchars($traductions['label_mdp_nouveau']) ?></label><br>
        <input type="password" id="mdp_nouveau" name="mdp_nouveau" required><br><br>

        <button type="submit"><?= htmlspecialchars($traductions['bouton_changer_mdp']) ?></button>
    </form>

    <h2><?= htmlspecialchars($traductions['supprimer_titre']) ?></h2>
    <p><?= htmlspecialchars($traductions['supprimer_avertissement']) ?></p>
    <form action="profil_modifier.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
        <input type="hidden" name="action" value="supprimer">

        <label for="mdp_suppression"><?= htmlspecialchars($traductions['label_mdp']) ?></label><br>
        <input type="password" id="mdp_suppression" name="mdp_suppression" required><br><br>

        <button type="submit"><?= htmlspecialchars($traductions['bouton_supprimer']) ?></button>
    </form>

    <p><a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a></p>
</body>

</html>
