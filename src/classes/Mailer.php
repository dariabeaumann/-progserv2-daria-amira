<?php

// Envoie des e-mails depuis l'application
class Mailer {
    // Adresse d'expédition (doit être une adresse de ton domaine chez Infomaniak)
    private const EXPEDITEUR = 'noreply@bike2fest.ch';
    private const NOM_EXPEDITEUR = "What's Your Kitty ?";

    // Retourne true si l'e-mail a été accepté par le serveur d'envoi
    public function envoyer(string $destinataire, string $sujet, string $message): bool {
        // On enlève les retours à la ligne : sinon quelqu'un pourrait ajouter de faux en-têtes
        $destinataire = str_replace(["\r", "\n"], '', $destinataire);
        $sujet = str_replace(["\r", "\n"], ' ', $sujet);

        if (!filter_var($destinataire, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Le sujet et le nom sont encodés pour garder les accents
        $sujetEncode = '=?UTF-8?B?' . base64_encode($sujet) . '?=';
        $nomEncode = '=?UTF-8?B?' . base64_encode(self::NOM_EXPEDITEUR) . '?=';

        $entetes = "From: " . $nomEncode . " <" . self::EXPEDITEUR . ">\r\n";
        $entetes .= "MIME-Version: 1.0\r\n";
        $entetes .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Lignes de 70 caractères maximum, avec des \r\n comme pour les e-mails
        $message = str_replace(["\r\n", "\r"], "\n", $message);
        $message = str_replace("\n", "\r\n", wordwrap($message, 70, "\n", true));

        // Le @ cache l'avertissement PHP (il montrerait des chemins du serveur) :
        // on s'appuie sur la valeur retournée (true ou false)
        return @mail($destinataire, $sujetEncode, $message, $entetes, '-f' . self::EXPEDITEUR);
    }
}
