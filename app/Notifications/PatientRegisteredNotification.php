<?php

namespace App\Notifications;

use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PatientRegisteredNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Patient $patient,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Patient registration confirmed')
            ->greeting("Hello {$this->patient->name},")
            ->line('Your patient registration was completed successfully.')
            ->line('We have received your document and contact details.')
            ->line('Thank you for registering.');
    }
}
