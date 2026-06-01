<?php

namespace Database\Factories;

use App\Enums\TrainingSheetStatus;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\TrainingSheet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingSheet>
 */
class TrainingSheetFactory extends Factory
{
    protected $model = TrainingSheet::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'trainer_id' => Trainer::factory(),
            'name' => 'Ficha ' . fake()->word(),
            'goal' => null,
            'division_type' => null,
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'status' => TrainingSheetStatus::Draft->value,
            'general_notes' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TrainingSheetStatus::Active->value,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TrainingSheetStatus::Draft->value,
        ]);
    }
}
