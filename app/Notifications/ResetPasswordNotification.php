<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    protected string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe - WariGo')
            ->greeting('Bonjour !')
            ->line('Vous recevez cet e-mail parce qu’une demande de réinitialisation du mot de passe de votre compte WariGo a été effectuée.')
            ->action('Réinitialiser mon mot de passe', $url)
            ->line('Ce lien de réinitialisation est valable pendant 60 minutes.')
            ->line('Si vous n’êtes pas à l’origine de cette demande, vous pouvez simplement ignorer cet e-mail. Votre mot de passe restera inchangé.')
            ->salutation("Cordialement,\nL'équipe WariGo");
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
