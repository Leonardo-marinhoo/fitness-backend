<?php

namespace App\Http\Requests\Api\Trainer;

use App\Enums\AssessmentInputMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePhysicalAssessmentRequest extends FormRequest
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
            'input_mode' => ['required', Rule::enum(AssessmentInputMode::class)],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assessment_date' => ['nullable', 'date'],
            'manual_method_name' => ['nullable', 'string', 'max:255'],
            'weight_kg' => ['nullable', 'numeric', 'min:10', 'max:500'],
            'height_cm' => ['nullable', 'numeric', 'min:50', 'max:300'],
            'bmr_kcal' => ['nullable', 'numeric', 'min:0'],
            'bmi' => ['nullable', 'numeric', 'min:0'],
            'body_fat_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'lean_mass_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fat_mass_kg' => ['nullable', 'numeric', 'min:0'],
            'lean_mass_kg' => ['nullable', 'numeric', 'min:0'],
            'waist_hip_ratio' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'circumferences' => ['nullable', 'array'],
            'circumferences.waist_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.abdomen_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.hip_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.right_arm_relaxed_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.right_arm_flexed_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.right_calf_cm' => ['nullable', 'numeric', 'min:0'],
            'circumferences.right_thigh_cm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds' => ['nullable', 'array'],
            'skinfolds.abdominal_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.triceps_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.suprailiac_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.midaxillary_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.subscapular_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.chest_mm' => ['nullable', 'numeric', 'min:0'],
            'skinfolds.thigh_mm' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
