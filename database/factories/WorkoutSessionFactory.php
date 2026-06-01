<?php

namespace Database\Factories;

use App\Enums\WorkoutSessionStatus;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\TrainingDay;
use App\Models\TrainingSheet;
use App\Models\WorkoutSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutSession>
 */
class WorkoutSessionFactory extends Factory
{
    protected $model = WorkoutSession::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'trainer_id' => Trainer::factory(),
            'training_sheet_id' => TrainingSheet::factory(),
            'training_day_id' => TrainingDay::factory(),
            'started_at' => now(),
            'finished_at' => null,
            'status' => WorkoutSessionStatus::Started->value,
            'student_notes' => null,
            'trainer_feedback' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => WorkoutSessionStatus::Completed->value,
            'finished_at' => now()->addHour(),
        ]);
    }

    public function started(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => WorkoutSessionStatus::Started->value,
            'finished_at' => null,
        ]);
    }
}
