<?php

namespace Database\Factories;

use App\Models\TrainingDay;
use App\Models\TrainingSheet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingDay>
 */
class TrainingDayFactory extends Factory
{
    protected $model = TrainingDay::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'training_sheet_id' => TrainingSheet::factory(),
            'name' => 'Treino ' . fake()->randomElement(['A', 'B', 'C', 'D']),
            'description' => null,
            'muscle_group_id' => null,
            'day_of_week' => null,
            'order' => 0,
            'notes' => null,
        ];
    }
}
