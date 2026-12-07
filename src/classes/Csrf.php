<?php

// Gère le jeton CSRF : il prouve qu'un formulaire vient bien de notre site
class Csrf {
    // Retourne le jeton (il est créé s'il n'existe pas encore)
    public static function token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // true si le jeton reçu est le bon
    public static function verifier(string $jeton): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $jeton);
    }

    // Crée un nouveau jeton (après un envoi réussi)
    public static function renouveler(): void {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
