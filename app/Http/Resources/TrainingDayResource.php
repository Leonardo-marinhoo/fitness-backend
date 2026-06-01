<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TrainingDay */
class TrainingDayResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'training_sheet_id' => $this->training_sheet_id,
            'name' => $this->name,
            'description' => $this->description,
            'muscle_group' => $this->whenLoaded('muscleGroup', fn () => MuscleGroupResource::make($this->muscleGroup)),
            'day_of_week' => $this->day_of_week?->value,
            'order' => $this->order,
            'notes' => $this->notes,
            'training_exercises' => $this->whenLoaded('trainingExercises', fn () => TrainingExerciseResource::collection($this->trainingExercises)),
        ];
    }
}
