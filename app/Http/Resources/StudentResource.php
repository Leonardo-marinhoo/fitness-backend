<?php

namespace App\Http\Resources;

use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Student */
class StudentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'trainer_id' => $this->trainer_id,
            'name' => $this->name,
            'birth_date' => $this->birth_date?->toDateString(),
            'gender' => $this->gender,
            'height' => $this->height,
            'weight' => $this->weight,
            'goal' => $this->goal,
            'training_level' => $this->training_level?->value,
            'physical_limitations' => $this->physical_limitations,
            'injuries' => $this->injuries,
            'photo_url' => PublicStoragePath::urlForApi($this->photo_url),
            'weekly_availability' => $this->weekly_availability,
            'gym_name' => $this->gym_name,
            'available_equipment' => $this->available_equipment,
            'created_at' => $this->created_at?->toIso8601String(),
            'anamnesis_completed_at' => $this->anamnesis_completed_at?->toIso8601String(),
            'has_completed_anamnesis' => $this->hasCompletedAnamnesis(),
            'anamnesis_viewed_by_trainer_at' => $this->anamnesis_viewed_by_trainer_at?->toIso8601String(),
            'anamnesis_viewed_by_trainer' => $this->anamnesis_viewed_by_trainer_at !== null,
            'user' => $this->whenLoaded('user', fn () => UserResource::make($this->user)),
            'anamnesis_photos' => $this->whenLoaded('anamnesisPhotos', fn () => $this->anamnesisPhotos->map(fn ($p) => [
                'type' => $p->type->value,
                'image_url' => PublicStoragePath::urlForApi($p->image_url),
            ])),
        ];
    }
}
