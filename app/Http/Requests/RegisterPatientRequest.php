<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:patients,email'],
            'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{6,14}$/'],
            'document_photo' => ['required', 'file', 'image', 'max:5120'],
        ];
    }
}
