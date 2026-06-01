<?php

namespace Database\Factories;

use App\Enums\AssessmentInputMode;
use App\Enums\AssessmentType;
use App\Models\PhysicalAssessment;
use App\Models\Student;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhysicalAssessment>
 */
class PhysicalAssessmentFactory extends Factory
{
    protected $model = PhysicalAssessment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $weight = fake()->randomFloat(2, 50, 130);
        $height = fake()->randomFloat(2, 150, 200);

        return [
            'student_id' => Student::factory(),
            'trainer_id' => Trainer::factory(),
            'type' => AssessmentType::PhysicalAssessment,
            'title' => 'Avaliação física - '.now()->format('d/m/Y'),
            'description' => null,
            'assessment_date' => now()->toDateString(),
            'input_mode' => AssessmentInputMode::Manual,
            'manual_method_name' => null,
            'formula_used' => null,
            'weight_kg' => $weight,
            'height_cm' => $height,
            'bmr_kcal' => null,
            'bmi' => null,
            'body_fat_percentage' => null,
            'lean_mass_percentage' => null,
            'fat_mass_kg' => null,
            'lean_mass_kg' => null,
            'waist_hip_ratio' => null,
            'calculation_metadata' => null,
            'notes' => null,
        ];
    }

    public function approximation(): static
    {
        return $this->state(fn (array $attributes): array => [
            'input_mode' => AssessmentInputMode::Approximation,
            'title' => 'Avaliação física inicial - Anamnese',
            'formula_used' => 'mifflin_st_jeor',
        ]);
    }

    public function automatic(): static
    {
        return $this->state(fn (array $attributes): array => [
            'input_mode' => AssessmentInputMode::Automatic,
            'formula_used' => 'mifflin_st_jeor',
        ]);
    }
}
