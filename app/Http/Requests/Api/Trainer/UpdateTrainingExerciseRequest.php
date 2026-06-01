<?php

namespace App\Http\Requests\Api\Trainer;

use App\Enums\PrescriptionType;
use App\Enums\SeriesMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTrainingExerciseRequest extends FormRequest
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
            'order' => ['nullable', 'integer'],
            'series_mode' => ['sometimes', new Enum(SeriesMode::class)],
            'prescription_type' => ['sometimes', new Enum(PrescriptionType::class)],
            'sets' => ['nullable', 'integer'],
            'reps_min' => ['nullable', 'integer'],
            'reps_max' => ['nullable', 'integer'],
            'reps_text' => ['nullable', 'string'],
            'duration_seconds' => ['nullable', 'integer'],
            'distance_meters' => ['nullable', 'integer'],
            'target_weight' => ['nullable', 'numeric'],
            'rest_seconds' => ['nullable', 'integer'],
            'cadence' => ['nullable', 'string'],
            'rir' => ['nullable', 'integer'],
            'rpe' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
