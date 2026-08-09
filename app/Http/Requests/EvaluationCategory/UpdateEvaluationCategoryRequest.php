<?php

namespace App\Http\Requests\EvaluationCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEvaluationCategoryRequest extends FormRequest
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
        $category = $this->route('evaluation_category');
        $parishId = $category?->parish_id;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('evaluation_categories', 'name')
                    ->ignore($category?->id)
                    ->where(function ($query) use ($parishId) {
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
        ];
    }
}
