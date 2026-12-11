<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends Notification
{
    use Queueable;

    /**
     * Canaux de notification.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Génération du mail de vérification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(
                Config::get('auth.verification.expire', 60)
            ),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );

        return (new MailMessage)
            ->subject('Vérification de votre adresse e-mail - WariGo')
            ->greeting('Bonjour !')
            ->line('Bienvenue sur WariGo !')
            ->line('Merci de votre inscription. Pour activer votre compte, veuillez confirmer votre adresse e-mail en cliquant sur le bouton ci-dessous.')
            ->action('Vérifier mon adresse e-mail', $verificationUrl)
            ->line('Ce lien de vérification est valable pendant ' . Config::get('auth.verification.expire', 60) . ' minutes.')
            ->line('Si vous n’êtes pas à l’origine de cette inscription, vous pouvez ignorer cet e-mail.')
            ->salutation("Cordialement,\nL'équipe WariGo");
    }

    /**
     * Représentation de la notification.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
