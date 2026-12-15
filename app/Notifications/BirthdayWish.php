<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BirthdayWish extends Notification implements ShouldQueue
{
    use Queueable; // sent in the background by the queue worker

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Happy Birthday! 🎉')
            ->greeting("Hi {$notifiable->name},")
            ->line('Happy Birthday! Wishing you a wonderful year ahead.');
    }
}
