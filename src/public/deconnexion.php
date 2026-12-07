<?php

require_once __DIR__ . '/../init.php';

// On se déconnecte seulement si le formulaire vient bien de notre site (jeton CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::verifier((string) ($_POST['csrf_token'] ?? ''))) {
    Auth::deconnecter();
}

header('Location: index.php');
exit;
