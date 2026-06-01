<?php

namespace App\Http\Requests\Api\Trainer;

use App\Enums\DayOfWeek;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreTrainingDayRequest extends FormRequest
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
            'description' => ['nullable', 'string'],
            'muscle_group_id' => ['nullable', 'exists:muscle_groups,id'],
            'day_of_week' => ['nullable', new Enum(DayOfWeek::class)],
            'order' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
