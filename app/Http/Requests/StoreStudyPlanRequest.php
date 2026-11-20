<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudyPlanRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'semester_id' => ['nullable', 'exists:semesters,id'],
            'courses' => ['array'],
            'courses.*.course_id' => ['required', 'exists:courses,id'],
            'courses.*.planned_credits' => ['required', 'integer', 'min:1', 'max:60'],
            'courses.*.status' => ['required', 'string', 'in:planned,in_progress,completed'],
        ];
    }
}
