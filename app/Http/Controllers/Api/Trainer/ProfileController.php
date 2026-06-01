<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\UpdateProfileRequest;
use App\Http\Resources\TrainerResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): TrainerResource
    {
        $trainer = $request->user()->trainer;

        return TrainerResource::make($trainer->load('user'));
    }

    public function update(UpdateProfileRequest $request): TrainerResource
    {
        $trainer = $request->user()->trainer;
        $trainer->update($request->validated());

        return TrainerResource::make($trainer->load('user'));
    }
}
