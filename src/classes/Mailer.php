<?php

// Envoie des e-mails depuis l'application (via le serveur SMTP d'Infomaniak)
class Mailer {
    private const EXPEDITEUR = 'noreply@bike2fest.ch';
    private const NOM_EXPEDITEUR = "What's Your Kitty ?";

    public function envoyer(string $destinataire, string $sujet, string $message): bool {
        // On enlève les retours à la ligne pour empêcher l'injection d'en-têtes
        $destinataire = str_replace(["\r", "\n"], '', $destinataire);
        $sujet = str_replace(["\r", "\n"], ' ', $sujet);

        if (!filter_var($destinataire, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Les identifiants SMTP sont dans config.php (jamais sur GitHub)
        $config = require __DIR__ . '/../public/config.php';
        if (
            empty($config['smtp_host']) || empty($config['smtp_port'])
            || empty($config['smtp_user']) || empty($config['smtp_pass'])
        ) {
            return false;
        }

        $connexion = @stream_socket_client(
            'ssl://' . $config['smtp_host'] . ':' . $config['smtp_port'],
            $codeErreur,
            $texteErreur,
            10
        );
        if ($connexion === false) {
            return false;
        }
        stream_set_timeout($connexion, 10);

        $sujetEncode = '=?UTF-8?B?' . base64_encode($sujet) . '?=';
        $nomEncode = '=?UTF-8?B?' . base64_encode(self::NOM_EXPEDITEUR) . '?=';

        $contenu = "From: " . $nomEncode . " <" . self::EXPEDITEUR . ">\r\n";
        $contenu .= "To: " . $destinataire . "\r\n";
        $contenu .= "Subject: " . $sujetEncode . "\r\n";
        $contenu .= "Date: " . date('r') . "\r\n";
        $contenu .= "MIME-Version: 1.0\r\n";
        $contenu .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $contenu .= "Content-Transfer-Encoding: base64\r\n";
        $contenu .= "\r\n";
        $contenu .= chunk_split(base64_encode($message));

        // Dialogue avec le serveur : chaque commande doit recevoir le bon code
        $ok = $this->lireReponse($connexion, '220')
            && $this->envoyerCommande($connexion, 'EHLO bike2fest.ch', '250')
            && $this->envoyerCommande($connexion, 'AUTH LOGIN', '334')
            && $this->envoyerCommande($connexion, base64_encode($config['smtp_user']), '334')
            && $this->envoyerCommande($connexion, base64_encode($config['smtp_pass']), '235')
            && $this->envoyerCommande($connexion, 'MAIL FROM:<' . self::EXPEDITEUR . '>', '250')
            && $this->envoyerCommande($connexion, 'RCPT TO:<' . $destinataire . '>', '250')
            && $this->envoyerCommande($connexion, 'DATA', '354')
            && $this->envoyerCommande($connexion, $contenu . "\r\n.", '250');

        @fwrite($connexion, "QUIT\r\n");
        fclose($connexion);

        return $ok;
    }

    // Envoie une commande puis vérifie la réponse du serveur
    private function envoyerCommande($connexion, string $commande, string $codeAttendu): bool {
        fwrite($connexion, $commande . "\r\n");
        return $this->lireReponse($connexion, $codeAttendu);
    }

    // Lit la réponse du serveur (elle peut faire plusieurs lignes)
    private function lireReponse($connexion, string $codeAttendu): bool {
        $ligne = '';
        while (($texte = fgets($connexion, 515)) !== false) {
            $ligne = $texte;
            // Une ligne "250 ..." (espace après le code) est la dernière
            if (isset($texte[3]) && $texte[3] === ' ') {
                break;
            }
        }
        return substr($ligne, 0, 3) === $codeAttendu;
    }
}
