<?php

namespace App\Http\Requests\Admin;

use App\GradingMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssessmentTypeRequest extends FormRequest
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
        $assessmentType = $this->route('assessmentType');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('assessment_types', 'slug')->ignore($assessmentType),
            ],
            'grading_mode' => ['required', Rule::in(array_column(GradingMode::cases(), 'value'))],
            'sort_order' => ['integer', 'min:0', 'max:999'],
        ];
    }
}
