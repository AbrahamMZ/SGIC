<?php

namespace App\Http\Requests\SpecialReviewProcess;

use Illuminate\Foundation\Http\FormRequest;

class StoreSpecialReviewProcessRequest extends FormRequest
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
            'sacrament_eligibility_id' => ['required', 'exists:sacrament_eligibilities,id'],
            'review_date' => ['nullable', 'date'],
            'review_comments' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sacrament_eligibility_id.required' => 'La elegibilidad es obligatoria.',
            'sacrament_eligibility_id.exists' => 'La elegibilidad seleccionada no existe.',
            'review_date.date' => 'La fecha de revisión no es válida.',
        ];
    }
}
