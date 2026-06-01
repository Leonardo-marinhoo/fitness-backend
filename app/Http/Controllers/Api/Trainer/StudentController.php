<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Requests\Api\Trainer\StoreStudentRequest;
use App\Http\Requests\Api\Trainer\UpdateStudentRequest;
use App\Http\Resources\RegistrationInvitationResource;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $trainer = $request->user()->trainer;

        $students = $trainer->students()->with('user')->get();

        return StudentResource::collection($students);
    }

    public function invite(Request $request): RegistrationInvitationResource
    {
        $trainer = $request->user()->trainer;
        $validated = $request->validate([
            'invited_name' => ['nullable', 'string', 'max:255'],
        ]);

        [$invitation, $token] = InvitationController::issue([
            'type' => 'student',
            'invited_by_user_id' => $request->user()->id,
            'trainer_id' => $trainer->id,
            'invited_name' => $validated['invited_name'] ?? null,
            'email' => null,
        ]);

        return RegistrationInvitationResource::make($invitation->load('trainer'))
            ->additional(['token' => $token]);
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $trainer = $request->user()->trainer;

        $student = DB::transaction(function () use ($request, $trainer): Student {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => UserRole::Student->value,
            ]);

            return Student::create([
                'user_id' => $user->id,
                'trainer_id' => $trainer->id,
                'name' => $request->name,
                'birth_date' => $request->birth_date,
                'gender' => $request->gender,
                'height' => $request->height,
                'weight' => $request->weight,
                'training_level' => $request->training_level,
                'gym_name' => $request->gym_name,
                'physical_limitations' => $request->physical_limitations,
                'injuries' => $request->injuries,
            ]);
        });

        return StudentResource::make($student->load('user'))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Student $student): StudentResource
    {
        $trainer = $request->user()->trainer;
        abort_if($student->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        // Mark anamnesis as viewed by trainer when they open the student detail
        if ($student->hasCompletedAnamnesis() && $student->anamnesis_viewed_by_trainer_at === null) {
            $student->update(['anamnesis_viewed_by_trainer_at' => now()]);
        }

        return StudentResource::make($student->load(['user', 'anamnesisPhotos', 'trainingSheets' => fn ($q) => $q->active()]));
    }

    public function update(UpdateStudentRequest $request, Student $student): StudentResource
    {
        $trainer = $request->user()->trainer;
        abort_if($student->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $student->update($request->validated());

        return StudentResource::make($student->load('user'));
    }

    public function destroy(Request $request, Student $student): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($student->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $hasActiveSessions = $student->workoutSessions()->exists();

        if ($hasActiveSessions) {
            abort(422, 'Não é possível remover um aluno com sessões de treino registradas.');
        }

        $student->user()->delete();
        $student->delete();

        return response()->json(['message' => 'Aluno removido com sucesso.']);
    }
}
