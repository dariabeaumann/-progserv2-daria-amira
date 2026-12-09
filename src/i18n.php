<?php

const COOKIE_NAME = 'language';
const DEFAULT_LANG = 'fr';
const COOKIE_DURATION = 30 * 24 * 60 * 60;   // 30 jours
const LANGUES_AUTORISEES = ['fr', 'en'];

// Si le menu de langue est envoyé : on crée le cookie, puis on recharge la page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    if (in_array($_POST['language'], LANGUES_AUTORISEES, true)) {
        setcookie(COOKIE_NAME, $_POST['language'], time() + COOKIE_DURATION);
    }
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// Langue du visiteur : celle du cookie si elle est autorisée, sinon le français
$lang = $_COOKIE[COOKIE_NAME] ?? DEFAULT_LANG;
if (!in_array($lang, LANGUES_AUTORISEES, true)) {
    $lang = DEFAULT_LANG;
}

$traductions = require __DIR__ . '/translations/' . $lang . '.php';
