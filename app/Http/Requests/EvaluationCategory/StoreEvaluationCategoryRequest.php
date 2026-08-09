<?php

namespace App\Http\Requests\EvaluationCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEvaluationCategoryRequest extends FormRequest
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
        $user = $this->user();
        $parishId = $user?->role === 'admin'
            ? $this->input('parish_id')
            : $user?->parish_id;

        return [
            'parish_id' => [
                Rule::requiredIf(fn () => $user?->role === 'admin' && $this->boolean('is_global') === false),
                'nullable',
                'exists:parishes,id',
            ],
            'is_global' => ['sometimes', 'boolean'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('evaluation_categories', 'name')->where(function ($query) use ($parishId) {
                    if ($parishId === null) {
                        return $query->whereNull('parish_id');
                    }

                    return $query->where('parish_id', $parishId);
                }),
            ],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.unique' => 'Ya existe una categoría con ese nombre en el alcance seleccionado.',
            'weight.required' => 'El peso es obligatorio.',
            'weight.numeric' => 'El peso debe ser numérico.',
            'weight.min' => 'El peso no puede ser menor a 0.',
            'weight.max' => 'El peso no puede ser mayor a 100.',
            'parish_id.exists' => 'La parroquia seleccionada no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user && $user->role !== 'admin') {
            $this->merge([
                'parish_id' => $user->parish_id,
                'is_global' => false,
            ]);
        }

        if ($this->boolean('is_global')) {
            $this->merge(['parish_id' => null]);
        }
    }
}
