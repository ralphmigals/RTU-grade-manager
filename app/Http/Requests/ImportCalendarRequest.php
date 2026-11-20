<?php

namespace App\Http\Requests;

use App\CalendarSourceType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportCalendarRequest extends FormRequest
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
            'calendar_file' => ['required', 'file', 'max:2048', 'extensions:ics,txt'],
            'source_type' => ['required', Rule::in(array_column(CalendarSourceType::cases(), 'value'))],
            'name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
