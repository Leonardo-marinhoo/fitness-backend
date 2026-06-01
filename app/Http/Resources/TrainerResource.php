<?php

namespace App\Http\Resources;

use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Trainer */
class TrainerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'cref' => $this->cref,
            'bio' => $this->bio,
            'instagram' => $this->instagram,
            'phone' => $this->phone,
            'photo_url' => PublicStoragePath::urlForApi($this->photo_url),
            'students_count' => $this->whenCounted('students'),
            'user' => $this->whenLoaded('user', fn () => UserResource::make($this->user)),
        ];
    }
}
