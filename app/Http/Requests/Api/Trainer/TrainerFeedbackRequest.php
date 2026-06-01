<?php

namespace App\Http\Requests\Api\Trainer;

use Illuminate\Foundation\Http\FormRequest;

class TrainerFeedbackRequest extends FormRequest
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
            'trainer_feedback' => ['required', 'string'],
        ];
    }
}
