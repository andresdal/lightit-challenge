<?php

namespace App\Services;

use App\Jobs\SendPatientRegistrationConfirmationJob;
use App\Models\Patient;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PatientRegistrationService
{
    /**
     * @param  array<string, mixed>  $validatedData
     */
    public function register(array $validatedData, UploadedFile $documentPhoto): Patient
    {
        return DB::transaction(function () use ($validatedData, $documentPhoto): Patient {
            $documentPhotoPath = $documentPhoto->store('patient-documents', 'public');

            $patient = Patient::query()->create([
                ...$validatedData,
                'document_photo_path' => $documentPhotoPath,
            ]);

            SendPatientRegistrationConfirmationJob::dispatch($patient)->afterCommit();

            return $patient;
        });
    }
}
