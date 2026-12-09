<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEventNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Event $event)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Nouvel événement : '.$this->event->title)
            ->greeting('Bonjour,')
            ->line('Un nouvel événement vient d’être ajouté à Event Planner.')
            ->line($this->event->title)
            ->line('Lieu : '.$this->event->place)
            ->action('Découvrir l’événement', route('events.show', $this->event));
    }
}
