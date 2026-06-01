<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TrainingExerciseSet */
class TrainingExerciseSetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'set_number' => $this->set_number,
            'set_type' => $this->set_type->value,
            'target_reps' => $this->target_reps,
            'target_reps_min' => $this->target_reps_min,
            'target_reps_max' => $this->target_reps_max,
            'target_weight' => $this->target_weight,
            'duration_seconds' => $this->duration_seconds,
            'distance_meters' => $this->distance_meters,
            'rest_seconds' => $this->rest_seconds,
            'rir' => $this->rir,
            'rpe' => $this->rpe,
            'notes' => $this->notes,
        ];
    }
}
