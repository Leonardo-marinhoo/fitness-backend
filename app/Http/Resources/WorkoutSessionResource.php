<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\WorkoutSession */
class WorkoutSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => $this->whenLoaded('student', fn () => StudentResource::make($this->student)),
            'trainer_id' => $this->trainer_id,
            'trainer' => $this->whenLoaded('trainer', fn () => TrainerResource::make($this->trainer)),
            'training_sheet_id' => $this->training_sheet_id,
            'training_day_id' => $this->training_day_id,
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'status' => $this->status->value,
            'student_notes' => $this->student_notes,
            'trainer_feedback' => $this->trainer_feedback,
            'duration_in_minutes' => $this->durationInMinutes(),
            'was_resumed' => $this->when(
                $this->getAttribute('was_resumed') !== null,
                fn () => (bool) $this->getAttribute('was_resumed'),
            ),
            'training_day' => $this->whenLoaded('trainingDay', fn () => TrainingDayResource::make($this->trainingDay)),
            'exercises' => $this->whenLoaded('exercises', fn () => WorkoutSessionExerciseResource::collection($this->exercises)),
        ];
    }
}
