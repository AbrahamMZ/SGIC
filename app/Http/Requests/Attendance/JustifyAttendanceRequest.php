<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class JustifyAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'justification_reason' => ['required', 'string', 'min:5', 'max:2000'],
            'justification_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'justification_reason.required' => 'El motivo de la justificación es obligatorio.',
            'justification_reason.min' => 'El motivo debe tener al menos 5 caracteres.',
            'justification_document.mimes' => 'El comprobante debe ser PDF, JPG o PNG.',
            'justification_document.max' => 'El comprobante no debe superar 5 MB.',
        ];
    }
}
