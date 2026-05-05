<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountRejected extends Notification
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
            ->subject('DormHub Account Application - Update')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Thank you for your interest in DormHub.')
            ->line('Unfortunately, your account application has been rejected.')
            ->line('This could be due to various reasons, including:')
            ->line('• Incomplete or invalid information provided')
            ->line('• Verification requirements not met')
            ->line('• Policy compliance issues')
            ->line('If you believe this is a mistake or have questions about your rejection, please contact our support team:')
            ->action('Contact Support', 'mailto:carrentalcallapp@gmail.com')
            ->line('You\'re welcome to apply again in the future with updated information.')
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
