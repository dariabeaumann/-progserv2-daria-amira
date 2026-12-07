<?php

// À inclure en haut de chaque page : classes, session et langue

require_once __DIR__ . '/autoload.php';

// Cookie de session protégé (invisible pour le JavaScript, pas envoyé depuis un autre site)
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/i18n.php';
