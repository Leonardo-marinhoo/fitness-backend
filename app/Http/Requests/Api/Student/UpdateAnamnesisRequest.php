<?php

namespace App\Http\Requests\Api\Student;

use App\Enums\TrainingLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateAnamnesisRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string'],
            'height' => ['nullable', 'numeric'],
            'weight' => ['nullable', 'numeric'],
            'goal' => ['nullable', 'string', 'max:100'],
            'training_level' => ['nullable', new Enum(TrainingLevel::class)],
            'physical_limitations' => ['nullable', 'string'],
            'injuries' => ['nullable', 'string'],
            'weekly_availability' => ['nullable', 'array'],
            'gym_name' => ['nullable', 'string'],
            'available_equipment' => ['nullable', 'string'],
        ];
    }
}
