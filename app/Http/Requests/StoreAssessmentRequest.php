<?php

namespace App\Http\Requests;

use App\GradingMode;
use App\Models\AssessmentType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAssessmentRequest extends FormRequest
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
        $userId = Auth::id();

        return [
            'course_id' => ['required', Rule::exists('courses', 'id')->where('user_id', $userId)],
            'assessment_type_id' => ['required', 'exists:assessment_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'due_at' => ['nullable', 'date'],
            'score' => ['nullable', 'numeric', 'min:0'],
            'max_score' => ['nullable', 'numeric', 'min:0.01'],
            'passed' => ['nullable', 'boolean'],
            'include_in_average' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'completed_at' => ['nullable', 'date'],
        ];
    }

    /**
     * Configure cross-field validation after the basic rules pass.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = AssessmentType::find($this->integer('assessment_type_id'));

            if ($type === null) {
                return;
            }

            $hasScore = $this->filled('score');
            $hasMaxScore = $this->filled('max_score');

            if ($type->grading_mode === GradingMode::PassFail) {
                if ($hasScore || $hasMaxScore) {
                    $validator->errors()->add('score', 'Ieskaites izmanto izpildīts/neizpildīts, nevis punktus.');
                }

                return;
            }

            if ($hasScore !== $hasMaxScore) {
                $validator->errors()->add('score', 'Jānorāda gan iegūtā, gan maksimālā atzīme.');

                return;
            }

            if ($hasScore && (float) $this->input('score') > (float) $this->input('max_score')) {
                $validator->errors()->add('score', 'Iegūtā atzīme nevar pārsniegt maksimālo atzīmi.');
            }

            if ($this->exists('passed')) {
                $validator->errors()->add('passed', 'Šim novērtējuma veidam neizmanto ieskaiti.');
            }
        });
    }
}
