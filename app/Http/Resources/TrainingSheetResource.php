<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TrainingSheet */
class TrainingSheetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'trainer_id' => $this->trainer_id,
            'name' => $this->name,
            'goal' => $this->goal,
            'division_type' => $this->division_type,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'status' => $this->status->value,
            'general_notes' => $this->general_notes,
            'training_days' => $this->whenLoaded('trainingDays', fn () => TrainingDayResource::collection($this->trainingDays)),
        ];
    }
}
