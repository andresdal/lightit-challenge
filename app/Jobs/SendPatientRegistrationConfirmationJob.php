<?php

namespace App\Jobs;

use App\Contracts\PatientNotificationSender;
use App\Models\Patient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPatientRegistrationConfirmationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Patient $patient,
    ) {
    }

    public function handle(PatientNotificationSender $patientNotificationSender): void
    {
        $patientNotificationSender->sendRegistrationConfirmation($this->patient);
    }
}
