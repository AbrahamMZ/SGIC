<?php

namespace App\Http\Requests\SpecialReviewProcess;

use App\Models\SpecialReviewProcess;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecideSpecialReviewProcessRequest extends FormRequest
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
            'doctrinal_knowledge_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'spiritual_maturity_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'community_participation_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'family_involvement_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'review_recommendation' => ['nullable', Rule::in(SpecialReviewProcess::RECOMMENDATIONS)],
            'review_comments' => ['nullable', 'string'],
            'final_decision' => ['nullable', Rule::in(SpecialReviewProcess::DECISIONS)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'final_decision.in' => 'La decisión final no es válida.',
            'review_recommendation.in' => 'La recomendación no es válida.',
            'doctrinal_knowledge_score.max' => 'El puntaje doctrinal no puede superar 100.',
            'spiritual_maturity_score.max' => 'El puntaje de madurez espiritual no puede superar 100.',
            'community_participation_score.max' => 'El puntaje de participación no puede superar 100.',
            'family_involvement_score.max' => 'El puntaje de involucramiento familiar no puede superar 100.',
        ];
    }
}
