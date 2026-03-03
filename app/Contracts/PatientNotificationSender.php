<?php

namespace App\Contracts;

use App\Models\Patient;

interface PatientNotificationSender
{
    public function sendRegistrationConfirmation(Patient $patient): void;
}
