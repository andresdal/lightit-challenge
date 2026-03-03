<?php

use App\Http\Controllers\Api\PatientRegistrationController;
use Illuminate\Support\Facades\Route;

Route::post('/patients/register', [PatientRegistrationController::class, 'store']);
