<?php

namespace App\Http\Requests;

use App\Models\ConditionOption;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCalculatorAnswersRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'integer', 'exists:condition_options,id'],
            'back' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ((array) $this->input('answers', []) as $questionId => $optionId) {
                $optionBelongsToQuestion = ConditionOption::query()
                    ->whereKey($optionId)
                    ->where('question_id', $questionId)
                    ->exists();

                if (! $optionBelongsToQuestion) {
                    $validator->errors()->add('answers.'.$questionId, 'The selected answer is invalid for this question.');
                }
            }
        });
    }
}
