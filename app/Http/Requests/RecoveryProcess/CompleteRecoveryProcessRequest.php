<?php

namespace App\Http\Requests\RecoveryProcess;

use Illuminate\Foundation\Http\FormRequest;

class CompleteRecoveryProcessRequest extends FormRequest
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
            'recovery_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'evaluation_comments' => ['nullable', 'string'],
            'approved' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'recovery_score.required' => 'El puntaje de recuperación es obligatorio.',
            'recovery_score.numeric' => 'El puntaje de recuperación debe ser numérico.',
            'recovery_score.min' => 'El puntaje mínimo es 0.',
            'recovery_score.max' => 'El puntaje máximo es 100.',
            'approved.required' => 'Debe indicar si la recuperación fue aprobada.',
            'approved.boolean' => 'El valor de aprobación no es válido.',
        ];
    }
}
