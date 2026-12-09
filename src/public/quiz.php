<?php

/** @var array $traductions */
/** @var string $lang */
require_once __DIR__ . '/../init.php';

// Page privée : il faut être connecté pour passer le quiz
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();
$questions = (new QuestionRepository())->findAll();

$erreur = '';
// Réponses déjà cochées (pour les garder si le formulaire revient avec une erreur)
$envoyees = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verifier($_POST['csrf_token'] ?? '')) {
        $erreur = $traductions['erreur_formulaire'];
    } else {
        $envoyees = is_array($_POST['reponse'] ?? null) ? $_POST['reponse'] : [];

        $choisies = [];
        $complet = true;

        foreach ($questions as $question) {
            $idReponse = (int) ($envoyees[$question->getId()] ?? 0);

            // On accepte seulement une réponse qui existe vraiment pour CETTE question
            if ($question->aLaReponse($idReponse)) {
                $choisies[] = $idReponse;
            } else {
                $complet = false;
            }
        }

        if (!$complet) {
            $erreur = $traductions['quiz_incomplet'];
        } else {
            $calculateur = new Calculateur();
            $resultat = $calculateur->calculer($choisies);

            $idTentative = (new TentativeRepository())->save(
                $utilisateur->getId(),
                $resultat['id_kitty'],
                $resultat['pourcentages']
            );

            header('Location: resultat.php?id=' . $idTentative);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['quiz_titre']) ?> - What's Your Kitty ?</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require __DIR__ . "/../menu.php"; ?>
    <h1><?= htmlspecialchars($traductions['quiz_titre']) ?></h1>
    <p><?= htmlspecialchars($traductions['quiz_intro']) ?></p>

    <?php if ($erreur !== ''): ?>
        <p><strong><?= htmlspecialchars($erreur) ?></strong></p>
    <?php endif; ?>

    <form method="POST" id="quiz-form"
        data-compteur="<?= htmlspecialchars($traductions['quiz_compteur']) ?>"
        data-erreur="<?= htmlspecialchars($traductions['quiz_choisir']) ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">

        <p id="compteur" hidden></p>
        <progress id="progression" max="<?= count($questions) ?>" value="1" hidden></progress>

        <?php foreach ($questions as $question): ?>
            <fieldset>
                <legend><?= htmlspecialchars($question->getTexte($lang)) ?></legend>

                <?php foreach ($question->getReponses() as $reponse): ?>
                    <p>
                        <label>
                            <input type="radio"
                                name="reponse[<?= htmlspecialchars((string) $question->getId()) ?>]"
                                value="<?= htmlspecialchars((string) $reponse->getId()) ?>"
                                <?= ((int) ($envoyees[$question->getId()] ?? 0)) === $reponse->getId() ? 'checked' : '' ?>>
                            <?= htmlspecialchars($reponse->getTexte($lang)) ?>
                        </label>
                    </p>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>

        <p id="message-choix" hidden></p>

        <button type="button" id="btn-precedent" class="bouton-clair" hidden><?= htmlspecialchars($traductions['quiz_precedent']) ?></button>
        <button type="button" id="btn-suivant" hidden><?= htmlspecialchars($traductions['quiz_suivant']) ?></button>
        <button type="submit" id="btn-valider"><?= htmlspecialchars($traductions['quiz_bouton']) ?></button>
    </form>

    <script src="quiz.js"></script>

    <p><a href="profil.php"><?= htmlspecialchars($traductions['nav_profil']) ?></a></p>
</body>

</html>
