<?php

namespace Database\Factories;

use App\Enums\StudentGoal;
use App\Enums\TrainingLevel;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'trainer_id' => Trainer::factory(),
            'name' => fake()->name(),
            'birth_date' => null,
            'gender' => null,
            'height' => null,
            'weight' => null,
            'goal' => null,
            'training_level' => null,
            'physical_limitations' => null,
            'injuries' => null,
            'weekly_availability' => null,
            'gym_name' => null,
            'available_equipment' => null,
            'anamnesis_completed_at' => null,
        ];
    }

    public function withAnamnesis(): static
    {
        return $this->state(fn (array $attributes): array => [
            'birth_date' => fake()->date(),
            'gender' => fake()->randomElement(['male', 'female']),
            'height' => fake()->randomFloat(2, 150, 200),
            'weight' => fake()->randomFloat(2, 50, 120),
            'goal' => fake()->randomElement(StudentGoal::cases())->value,
            'training_level' => fake()->randomElement(TrainingLevel::cases())->value,
            'gym_name' => fake()->company(),
            'anamnesis_completed_at' => now(),
        ]);
    }
}
