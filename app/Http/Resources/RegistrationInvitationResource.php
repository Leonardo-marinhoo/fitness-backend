<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\RegistrationInvitation */
class RegistrationInvitationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $token = $this->additional['token'] ?? null;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'invited_name' => $this->invited_name,
            'email' => $this->email,
            'used_at' => $this->used_at?->toIso8601String(),
            'is_used' => $this->isUsed(),
            'invite_url' => is_string($token) ? $this->buildInviteUrl($token) : null,
            'trainer' => $this->whenLoaded('trainer', fn () => TrainerResource::make($this->trainer)),
        ];
    }

    private function buildInviteUrl(string $token): string
    {
        return rtrim((string) config('app.frontend_url', config('app.url')), '/').'/convite/'.$token;
    }
}
