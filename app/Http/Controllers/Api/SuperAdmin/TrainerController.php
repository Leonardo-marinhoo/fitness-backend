<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Resources\RegistrationInvitationResource;
use App\Http\Resources\TrainerResource;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrainerController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $trainers = Trainer::query()
            ->with('user')
            ->withCount('students')
            ->orderBy('name')
            ->get();

        return TrainerResource::collection($trainers);
    }

    public function invite(Request $request): RegistrationInvitationResource
    {
        $validated = $request->validate([
            'invited_name' => ['nullable', 'string', 'max:255'],
        ]);

        [$invitation, $token] = InvitationController::issue([
            'type' => 'trainer',
            'invited_by_user_id' => $request->user()->id,
            'invited_name' => $validated['invited_name'] ?? null,
            'email' => null,
        ]);

        return RegistrationInvitationResource::make($invitation)
            ->additional(['token' => $token]);
    }
}
