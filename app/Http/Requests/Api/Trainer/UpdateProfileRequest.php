<?php

namespace App\Http\Requests\Api\Trainer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'cref' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'instagram' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
        ];
    }
}
