<?php

namespace App\Http\Resources;

use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Exercise */
class ExerciseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'muscle_group' => $this->whenLoaded('muscleGroup', fn () => MuscleGroupResource::make($this->muscleGroup)),
            'category' => $this->category,
            'equipment' => $this->equipment,
            'video_url' => $this->video_url,
            'image_url' => PublicStoragePath::urlForApi($this->image_url),
            'instructions' => $this->instructions,
            'is_global' => $this->is_global,
            'created_by_trainer_id' => $this->created_by_trainer_id,
        ];
    }
}
