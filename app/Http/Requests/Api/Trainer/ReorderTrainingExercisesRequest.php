<?php

namespace App\Http\Requests\Api\Trainer;

use Illuminate\Foundation\Http\FormRequest;

class ReorderTrainingExercisesRequest extends FormRequest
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
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:training_exercises,id'],
            'items.*.order' => ['required', 'integer'],
        ];
    }
}
