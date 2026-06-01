<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TrainingExercise */
class TrainingExerciseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'training_day_id' => $this->training_day_id,
            'exercise' => $this->whenLoaded('exercise', fn () => ExerciseResource::make($this->exercise)),
            'order' => $this->order,
            'series_mode' => $this->series_mode->value,
            'prescription_type' => $this->prescription_type->value,
            'sets' => $this->sets,
            'reps_min' => $this->reps_min,
            'reps_max' => $this->reps_max,
            'reps_text' => $this->reps_text,
            'duration_seconds' => $this->duration_seconds,
            'distance_meters' => $this->distance_meters,
            'target_weight' => $this->target_weight,
            'rest_seconds' => $this->rest_seconds,
            'cadence' => $this->cadence,
            'rir' => $this->rir,
            'rpe' => $this->rpe,
            'notes' => $this->notes,
            'sets_detail' => $this->whenLoaded(
                'setDetails',
                fn () => TrainingExerciseSetResource::collection($this->setDetails),
            ),
        ];
    }
}
