<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountApproved extends Notification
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
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 Your DormHub Account Has Been Approved!')
            ->greeting('Great news, ' . $notifiable->name . '!')
            ->line('Your DormHub account has been successfully approved by our admin team.')
            ->line('You can now log in with your credentials and start using DormHub.')
            ->action('Log In Now', url('/login'))
            ->line('Your login email: ' . $notifiable->email)
            ->line('If you need any assistance, please don\'t hesitate to contact our support team.')
            ->line('Best regards,')
            ->line('DormHub Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
