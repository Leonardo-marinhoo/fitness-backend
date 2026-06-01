<?php

namespace App\Http\Requests\Api\Trainer;

use App\Enums\TrainingLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreStudentRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string'],
            'height' => ['nullable', 'numeric'],
            'weight' => ['nullable', 'numeric'],
            'training_level' => ['nullable', new Enum(TrainingLevel::class)],
            'gym_name' => ['nullable', 'string'],
            'physical_limitations' => ['nullable', 'string'],
            'injuries' => ['nullable', 'string'],
        ];
    }
}
