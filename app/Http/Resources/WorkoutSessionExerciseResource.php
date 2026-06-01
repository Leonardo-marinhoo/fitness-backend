<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\WorkoutSessionExercise */
class WorkoutSessionExerciseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'training_exercise_id' => $this->training_exercise_id,
            'exercise_id' => $this->exercise_id,
            'status' => $this->status->value,
            'performed_sets' => $this->performed_sets,
            'performed_reps' => $this->performed_reps,
            'performed_weight' => $this->performed_weight,
            'difficulty' => $this->difficulty,
            'pain_level' => $this->pain_level,
            'student_feedback' => $this->student_feedback,
            'exercise' => $this->whenLoaded('exercise', fn () => ExerciseResource::make($this->exercise)),
            'training_exercise' => $this->whenLoaded(
                'trainingExercise',
                fn () => TrainingExerciseResource::make($this->trainingExercise),
            ),
            'sets' => $this->whenLoaded('sets', fn () => WorkoutSessionExerciseSetResource::collection($this->sets)),
        ];
    }
}
