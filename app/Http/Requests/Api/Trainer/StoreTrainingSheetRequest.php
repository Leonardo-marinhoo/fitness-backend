<?php

namespace App\Http\Requests\Api\Trainer;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingSheetRequest extends FormRequest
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
        return [
            'student_id' => ['required', 'exists:students,id'],
            'name' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string'],
            'division_type' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'general_notes' => ['nullable', 'string'],
        ];
    }
}
