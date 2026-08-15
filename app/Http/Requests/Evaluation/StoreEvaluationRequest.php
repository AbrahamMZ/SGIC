<?php

namespace App\Http\Requests\Evaluation;

use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Services\ComputeEligibility;
use App\Support\QualitativeScore;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'parish_id' => ['required', 'exists:parishes,id'],
            'student_id' => ['required', 'exists:students,id'],
            'academic_level_id' => ['required', 'exists:academic_levels,id'],
            'school_year' => ['required', 'string', 'max:20'],
            'period' => ['required', Rule::in(Evaluation::PERIODS)],
            'status' => ['required', Rule::in(Evaluation::STATUSES)],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.evaluation_category_id' => ['required', 'exists:evaluation_categories,id', 'distinct'],
            'scores.*.score' => ['required', 'numeric', 'min:0', 'max:100'],
            'scores.*.qualitative_label' => ['nullable', 'string', Rule::in(QualitativeScore::codes())],
            'scores.*.observation' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parish_id.required' => 'La parroquia es obligatoria.',
            'student_id.required' => 'El estudiante es obligatorio.',
            'academic_level_id.required' => 'El nivel académico es obligatorio.',
            'school_year.required' => 'El año lectivo es obligatorio.',
            'period.required' => 'El periodo es obligatorio.',
            'period.in' => 'El periodo seleccionado no es válido.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
            'scores.required' => 'Debe capturar al menos una calificación por categoría.',
            'scores.min' => 'Debe capturar al menos una calificación por categoría.',
            'scores.*.evaluation_category_id.required' => 'La categoría es obligatoria.',
            'scores.*.evaluation_category_id.exists' => 'La categoría seleccionada no existe.',
            'scores.*.evaluation_category_id.distinct' => 'No puede repetir la misma categoría.',
            'scores.*.score.required' => 'La calificación es obligatoria.',
            'scores.*.score.min' => 'La calificación mínima es 0.',
            'scores.*.score.max' => 'La calificación máxima es 100.',
        ];
    }

    /**
     * @return array<\Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $scores = $this->input('scores', []);
                $categoryIds = collect($scores)->pluck('evaluation_category_id')->filter()->unique();
                $categories = EvaluationCategory::query()->whereIn('id', $categoryIds)->get();

                $compute = app(ComputeEligibility::class);
                if (! $compute->categoryWeightsSumToHundred($scores, $categories)) {
                    $sum = round($categories->sum(fn ($c) => (float) $c->weight), 2);
                    $validator->errors()->add(
                        'scores',
                        "Los pesos de las categorías usadas deben sumar 100. Suma actual: {$sum}."
                    );
                }

                $exists = Evaluation::query()
                    ->where('student_id', $this->input('student_id'))
                    ->where('academic_level_id', $this->input('academic_level_id'))
                    ->where('school_year', $this->input('school_year'))
                    ->where('period', $this->input('period'))
                    ->exists();

                if ($exists) {
                    $validator->errors()->add(
                        'period',
                        'Ya existe una evaluación para este estudiante, nivel, año y periodo.'
                    );
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user && $user->role !== 'admin' && $user->parish_id) {
            $this->merge(['parish_id' => $user->parish_id]);
        }
    }
}
