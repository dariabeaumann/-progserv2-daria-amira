<?php

require_once __DIR__ . '/../init.php';

// Règles de validation
const PSEUDO_MIN = 2;
const PSEUDO_MAX = 50;
const EMAIL_MAX = 100;
const MOT_DE_PASSE_MIN = 8;
const MOT_DE_PASSE_MAX = 72;

$erreurs = [];
$pseudo = '';
$email = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On ne fait pas confiance aux saisies : on les récupère, puis on les vérifie
    $jeton = (string) ($_POST['csrf_token'] ?? '');
    $pseudo = trim((string) ($_POST['pseudo'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');
    $confirmation = (string) ($_POST['confirmation'] ?? '');

    if (!Csrf::verifier($jeton)) {
        $erreurs[] = $traductions['erreur_formulaire'];
    }

    if (mb_strlen($pseudo) < PSEUDO_MIN || mb_strlen($pseudo) > PSEUDO_MAX) {
        $erreurs[] = $traductions['erreur_pseudo'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > EMAIL_MAX) {
        $erreurs[] = $traductions['erreur_email'];
    }

    if (strlen($motDePasse) < MOT_DE_PASSE_MIN || strlen($motDePasse) > MOT_DE_PASSE_MAX) {
        $erreurs[] = $traductions['erreur_mdp_taille'];
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = $traductions['erreur_mdp_different'];
    }

    // Si tout est valide, on enregistre
    if (empty($erreurs)) {
        $repository = new UtilisateurRepository();

        if ($repository->emailExiste($email)) {
            $erreurs[] = $traductions['erreur_email_pris'];
        } else {
            try {
                // Le mot de passe est haché ici, il n'est jamais enregistré en clair
                $utilisateur = new Utilisateur(
                    0,
                    $pseudo,
                    $email,
                    password_hash($motDePasse, PASSWORD_DEFAULT),
                    Utilisateur::ROLE_USER,
                    $lang,
                    ''
                );

                $repository->save($utilisateur);

                // E-mail de bienvenue (si l'envoi échoue, le compte est quand même créé)
                $mailer = new Mailer();
                $mailer->envoyer(
                    $email,
                    sprintf($traductions['mail_bienvenue_sujet'], $pseudo),
                    sprintf($traductions['mail_bienvenue_texte'], $pseudo)
                );

                $succes = true;
                $pseudo = '';
                $email = '';
                Csrf::renouveler();
            } catch (PDOException $e) {
                $erreurs[] = $traductions['erreur_creation'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['inscription_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . '/../menu.php'; ?>

    <h1><?= htmlspecialchars($traductions['inscription_titre']) ?></h1>

    <?php if ($succes): ?>
        <p><?= htmlspecialchars($traductions['inscription_succes']) ?>
            <a href="connexion.php"><?= htmlspecialchars($traductions['nav_connexion']) ?></a>
        </p>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="inscription.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">

        <label for="pseudo"><?= htmlspecialchars($traductions['label_pseudo']) ?></label><br>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>" required><br><br>

        <label for="email"><?= htmlspecialchars($traductions['label_email']) ?></label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br><br>

        <label for="mot_de_passe"><?= htmlspecialchars($traductions['label_mdp']) ?></label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required><br><br>

        <label for="confirmation"><?= htmlspecialchars($traductions['label_confirmation']) ?></label><br>
        <input type="password" id="confirmation" name="confirmation" required><br><br>

        <button type="submit"><?= htmlspecialchars($traductions['bouton_inscription']) ?></button>
    </form>
</body>

</html>
