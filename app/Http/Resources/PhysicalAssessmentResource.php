<?php

namespace App\Http\Resources;

use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PhysicalAssessment */
class PhysicalAssessmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'trainer_id' => $this->trainer_id,
            'type' => $this->type->value,
            'title' => $this->title,
            'description' => $this->description,
            'assessment_date' => $this->assessment_date?->toDateString(),
            'input_mode' => $this->input_mode->value,
            'manual_method_name' => $this->manual_method_name,
            'formula_used' => $this->formula_used,
            'weight_kg' => $this->weight_kg,
            'height_cm' => $this->height_cm,
            'bmr_kcal' => $this->bmr_kcal,
            'bmi' => $this->bmi,
            'body_fat_percentage' => $this->body_fat_percentage,
            'lean_mass_percentage' => $this->lean_mass_percentage,
            'fat_mass_kg' => $this->fat_mass_kg,
            'lean_mass_kg' => $this->lean_mass_kg,
            'waist_hip_ratio' => $this->waist_hip_ratio,
            'calculation_metadata' => $this->calculation_metadata,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'circumference' => $this->whenLoaded('circumference', fn () => $this->circumference ? [
                'waist_cm' => $this->circumference->waist_cm,
                'abdomen_cm' => $this->circumference->abdomen_cm,
                'hip_cm' => $this->circumference->hip_cm,
                'right_arm_relaxed_cm' => $this->circumference->right_arm_relaxed_cm,
                'right_arm_flexed_cm' => $this->circumference->right_arm_flexed_cm,
                'right_calf_cm' => $this->circumference->right_calf_cm,
                'right_thigh_cm' => $this->circumference->right_thigh_cm,
            ] : null),
            'skinfold' => $this->whenLoaded('skinfold', fn () => $this->skinfold ? [
                'abdominal_mm' => $this->skinfold->abdominal_mm,
                'triceps_mm' => $this->skinfold->triceps_mm,
                'suprailiac_mm' => $this->skinfold->suprailiac_mm,
                'midaxillary_mm' => $this->skinfold->midaxillary_mm,
                'subscapular_mm' => $this->skinfold->subscapular_mm,
                'chest_mm' => $this->skinfold->chest_mm,
                'thigh_mm' => $this->skinfold->thigh_mm,
            ] : null),
            'photos' => $this->whenLoaded('photos', fn () => $this->photos->map(fn ($p) => [
                'id' => $p->id,
                'type' => $p->type->value,
                'image_url' => PublicStoragePath::urlForApi($p->image_url),
            ])),
        ];
    }
}
