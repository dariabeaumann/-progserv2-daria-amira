<?php

// Gère la connexion de l'utilisateur et ses droits
class Auth {
    // Connecte l'utilisateur : on garde son id dans la session
    public static function connecter(Utilisateur $utilisateur): void {
        session_regenerate_id(true);
        $_SESSION['id_utilisateur'] = $utilisateur->getId();
    }

    // Déconnecte l'utilisateur
    public static function deconnecter(): void {
        $_SESSION = [];
        session_destroy();
    }

    // Retourne l'utilisateur connecté, ou null si personne n'est connecté
    public static function utilisateur() {
        if (!isset($_SESSION['id_utilisateur'])) {
            return null;
        }

        $repository = new UtilisateurRepository();
        return $repository->findById($_SESSION['id_utilisateur']);
    }

    // Pour les pages privées : sinon on renvoie vers la connexion
    public static function exigerConnexion(): void {
        if (self::utilisateur() === null) {
            header('Location: connexion.php');
            exit;
        }
    }

    // Pour les pages admin : il faut être connecté et admin
    public static function exigerAdmin(): void {
        self::exigerConnexion();

        if (!self::utilisateur()->estAdmin()) {
            global $traductions;
            http_response_code(403);
            echo htmlspecialchars($traductions['acces_refuse']);
            exit;
        }
    }
}
