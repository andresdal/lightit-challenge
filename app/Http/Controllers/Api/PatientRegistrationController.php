<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterPatientRequest;
use App\Services\PatientRegistrationService;
use Illuminate\Http\JsonResponse;

class PatientRegistrationController extends Controller
{
    public function __construct(
        private readonly PatientRegistrationService $patientRegistrationService,
    ) {
    }

    public function store(RegisterPatientRequest $request): JsonResponse
    {
        $patient = $this->patientRegistrationService->register(
            $request->safe()->except('document_photo'),
            $request->file('document_photo'),
        );

        return response()->json([
            'data' => [
                'id' => $patient->id,
                'name' => $patient->name,
                'email' => $patient->email,
                'phone' => $patient->phone,
                'document_photo_path' => $patient->document_photo_path,
                'created_at' => $patient->created_at,
            ],
        ], 201);
    }
}
