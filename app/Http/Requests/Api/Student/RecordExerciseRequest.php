<?php

namespace App\Http\Requests\Api\Student;

use App\Enums\WorkoutSessionExerciseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class RecordExerciseRequest extends FormRequest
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
            'status' => ['required', new Enum(WorkoutSessionExerciseStatus::class)],
            'performed_sets' => ['nullable', 'integer'],
            'performed_reps' => ['nullable', 'integer'],
            'performed_weight' => ['nullable', 'numeric'],
            'difficulty' => ['nullable', 'integer', 'min:1', 'max:10'],
            'pain_level' => ['nullable', 'integer', 'min:0', 'max:10'],
            'student_feedback' => ['nullable', 'string'],
            'sets' => ['nullable', 'array'],
            'sets.*.set_number' => ['required_with:sets', 'integer'],
            'sets.*.training_exercise_set_id' => ['nullable', 'exists:training_exercise_sets,id'],
            'sets.*.performed_reps' => ['nullable', 'integer'],
            'sets.*.performed_weight' => ['nullable', 'numeric'],
            'sets.*.duration_seconds' => ['nullable', 'integer'],
            'sets.*.distance_meters' => ['nullable', 'integer'],
            'sets.*.difficulty' => ['nullable', 'integer'],
            'sets.*.pain_level' => ['nullable', 'integer'],
            'sets.*.completed' => ['nullable', 'boolean'],
            'sets.*.student_feedback' => ['nullable', 'string'],
        ];
    }
}
