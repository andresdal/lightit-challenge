<?php

namespace Tests\Feature;

use App\Jobs\SendPatientRegistrationConfirmationJob;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PatientRegistrationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_registers_a_patient_and_dispatches_confirmation_job(): void
    {
        Queue::fake();
        Storage::fake('public');

        $response = $this->postJson('/api/patients/register', [
            'name' => 'Jane Doe',
            'email' => 'jane.doe@example.com',
            'phone' => '+5491122334455',
            'document_photo' => UploadedFile::fake()->image('document.jpg'),
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'phone',
                    'document_photo_path',
                    'created_at',
                ],
            ]);

        $this->assertDatabaseHas('patients', [
            'email' => 'jane.doe@example.com',
            'phone' => '+5491122334455',
        ]);

        $storedPath = $response->json('data.document_photo_path');
        Storage::disk('public')->assertExists($storedPath);

        Queue::assertPushed(SendPatientRegistrationConfirmationJob::class, 1);
    }

    public function test_it_returns_validation_errors_for_missing_fields(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/patients/register', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'document_photo']);
    }

    public function test_it_rejects_invalid_email_phone_and_non_image_document(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/api/patients/register', [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'phone' => '1234',
            'document_photo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'phone', 'document_photo']);
    }

    public function test_it_rejects_duplicate_email(): void
    {
        Storage::fake('public');

        Patient::factory()->create([
            'email' => 'already.used@example.com',
        ]);

        $response = $this->postJson('/api/patients/register', [
            'name' => 'Another Patient',
            'email' => 'already.used@example.com',
            'phone' => '+5491199998888',
            'document_photo' => UploadedFile::fake()->image('document.jpg'),
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }
}
