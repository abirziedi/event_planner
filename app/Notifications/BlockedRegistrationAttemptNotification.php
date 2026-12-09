<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BlockedRegistrationAttemptNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $email,
        private readonly string $submittedName,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Tentative d’inscription avec une adresse bloquée')
            ->greeting('Bonjour,')
            ->line('Une inscription avec une adresse e-mail bloquée a été refusée.')
            ->line('Adresse e-mail : '.$this->email)
            ->line('Nom saisi : '.$this->submittedName)
            ->action('Consulter les utilisateurs', url('/admin/users'));
    }
}
