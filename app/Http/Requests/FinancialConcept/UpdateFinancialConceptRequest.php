<?php

namespace App\Http\Requests\FinancialConcept;

use App\Models\FinancialConcept;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFinancialConceptRequest extends FormRequest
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
        /** @var FinancialConcept $concept */
        $concept = $this->route('concept');
        $parishId = $concept->parish_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('financial_concepts', 'code')
                    ->where(fn ($q) => $q->where('parish_id', $parishId))
                    ->ignore($concept->id),
            ],
            'type' => ['required', Rule::in(FinancialConcept::TYPES)],
            'category' => ['nullable', 'string', Rule::in(FinancialConcept::CATEGORIES)],
            'default_amount' => ['nullable', 'numeric', 'min:0'],
            'requires_student' => ['sometimes', 'boolean'],
            'requires_receipt' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del concepto es obligatorio.',
            'code.required' => 'El código del concepto es obligatorio.',
            'code.unique' => 'Ya existe un concepto con ese código en la parroquia.',
            'type.required' => 'El tipo es obligatorio.',
        ];
    }
}
