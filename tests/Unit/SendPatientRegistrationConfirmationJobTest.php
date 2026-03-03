<?php

namespace Tests\Unit;

use App\Contracts\PatientNotificationSender;
use App\Jobs\SendPatientRegistrationConfirmationJob;
use App\Models\Patient;
use Mockery;
use PHPUnit\Framework\Attributes\CoversClass;
use Tests\TestCase;

#[CoversClass(SendPatientRegistrationConfirmationJob::class)]
class SendPatientRegistrationConfirmationJobTest extends TestCase
{
    public function test_it_uses_notification_sender_adapter(): void
    {
        $patient = Patient::factory()->make();

        $sender = Mockery::mock(PatientNotificationSender::class);
        $sender
            ->shouldReceive('sendRegistrationConfirmation')
            ->once()
            ->with($patient);

        $job = new SendPatientRegistrationConfirmationJob($patient);

        $job->handle($sender);
    }
}
