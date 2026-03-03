<?php

namespace App\Services\Notifications;

use App\Contracts\PatientNotificationSender;
use App\Models\Patient;
use App\Notifications\PatientRegisteredNotification;
use Illuminate\Support\Facades\Notification;

class EmailPatientNotificationSender implements PatientNotificationSender
{
    public function sendRegistrationConfirmation(Patient $patient): void
    {
        Notification::route('mail', $patient->email)
            ->notify(new PatientRegisteredNotification($patient));
    }
}
