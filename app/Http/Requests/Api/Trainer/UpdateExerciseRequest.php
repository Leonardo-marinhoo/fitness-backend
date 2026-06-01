<?php

namespace App\Http\Requests\Api\Trainer;

use App\Enums\ExerciseCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExerciseRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'muscle_group_id' => ['nullable', 'exists:muscle_groups,id'],
            'category' => ['nullable', Rule::enum(ExerciseCategory::class)],
            'equipment' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'instructions' => ['nullable', 'string'],
        ];
    }
}
