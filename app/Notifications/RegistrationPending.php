<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationPending extends Notification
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
            ->subject('Welcome to DormHub - Account Pending Approval')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for registering with DormHub.')
            ->line('Your account is currently pending admin verification. This usually takes 24-48 hours.')
            ->line('We will notify you via email once your account has been approved and you can log in.')
            ->line('What happens next:')
            ->line('✓ Your registration is being reviewed by our admin team')
            ->line('✓ You will receive an approval email at this address')
            ->line('✓ After approval, you can log in with your credentials')
            ->line('If you have any questions, feel free to contact us.')
            ->action('Visit DormHub', url('/'))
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
