<?php

namespace App\Http\Requests\FinancialConcept;

use App\Models\FinancialConcept;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFinancialConceptRequest extends FormRequest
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
        $parishId = $this->user()?->role === 'admin'
            ? $this->input('parish_id')
            : $this->user()?->parish_id;

        return [
            'parish_id' => ['nullable', 'integer', 'exists:parishes,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('financial_concepts', 'code')->where(fn ($q) => $q->where('parish_id', $parishId)),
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
            'type.in' => 'El tipo debe ser ingreso o gasto.',
            'default_amount.min' => 'El monto por defecto no puede ser negativo.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->user()?->role !== 'admin') {
            $this->merge(['parish_id' => $this->user()?->parish_id]);
        }
    }
}
