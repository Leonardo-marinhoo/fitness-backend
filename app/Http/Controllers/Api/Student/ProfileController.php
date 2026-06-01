<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Student\UpdateProfileRequest;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): StudentResource
    {
        $student = $request->user()->student;

        return StudentResource::make($student->load('user'));
    }

    public function update(UpdateProfileRequest $request): StudentResource
    {
        $student = $request->user()->student;
        $student->update($request->validated());

        return StudentResource::make($student->load('user'));
    }
}
