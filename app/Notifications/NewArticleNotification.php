<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Delivery channels
     */
    public function via(object $notifiable): array
    {
        if ($notifiable->role === 'admin') {
            return ['database'];
        }

        if ($notifiable->role === 'writer') {
            return ['mail'];
        }

        return [];
    }

    /**
     * Database notification for admins
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New Article Published',
            'message' => 'A new article has been published.',
        ];
    }

    /**
     * Email notification for writers
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Article Published')
            ->line('A new article has been published.')
            ->action('View Articles', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Array representation
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
