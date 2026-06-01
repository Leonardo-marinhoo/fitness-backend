<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\WorkoutSessionExerciseSet */
class WorkoutSessionExerciseSetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'set_number' => $this->set_number,
            'performed_reps' => $this->performed_reps,
            'performed_weight' => $this->performed_weight,
            'duration_seconds' => $this->duration_seconds,
            'distance_meters' => $this->distance_meters,
            'difficulty' => $this->difficulty,
            'pain_level' => $this->pain_level,
            'completed' => $this->completed,
            'student_feedback' => $this->student_feedback,
        ];
    }
}
