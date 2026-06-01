<?php

namespace App\Http\Controllers\Api;

use App\Enums\TrainingLevel;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\RegistrationInvitationResource;
use App\Http\Resources\UserResource;
use App\Models\RegistrationInvitation;
use App\Models\Student as StudentModel;
use App\Models\Trainer as TrainerModel;
use App\Models\User;
use App\Support\Auth\ApiTokenCookieFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;

class InvitationController extends Controller
{
    public function show(string $token): RegistrationInvitationResource
    {
        $invitation = $this->findInvitation($token);

        abort_if($invitation->isUsed(), 410, 'Este convite já foi utilizado.');

        return RegistrationInvitationResource::make($invitation->load('trainer.user'))
            ->additional(['token' => $token]);
    }

    public function accept(Request $request, string $token): JsonResponse
    {
        $invitation = $this->findInvitation($token);

        abort_if($invitation->isUsed(), 410, 'Este convite já foi utilizado.');

        $rules = $invitation->type === 'trainer'
            ? $this->trainerRules()
            : $this->studentRules();

        $validated = $request->validate($rules);

        $user = DB::transaction(function () use ($invitation, $validated, $request): User {
            /** @var RegistrationInvitation $lockedInvitation */
            $lockedInvitation = RegistrationInvitation::query()
                ->whereKey($invitation->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($lockedInvitation->isUsed(), 410, 'Este convite já foi utilizado.');

            $photo = $request->file('photo');
            $photoPath = $photo instanceof UploadedFile
                ? Storage::disk('public')->put(
                    $lockedInvitation->type === 'trainer' ? 'trainer-photos' : 'student-photos',
                    $photo
                )
                : null;

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $lockedInvitation->type === 'trainer'
                    ? UserRole::Trainer->value
                    : UserRole::Student->value,
            ]);

            if ($lockedInvitation->type === 'trainer') {
                TrainerModel::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'cref' => $validated['cref'] ?? null,
                    'bio' => $validated['bio'] ?? null,
                    'instagram' => $validated['instagram'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'photo_url' => $photoPath,
                ]);
            } else {
                StudentModel::create([
                    'user_id' => $user->id,
                    'trainer_id' => $lockedInvitation->trainer_id,
                    'name' => $validated['name'],
                    'birth_date' => $validated['birth_date'] ?? null,
                    'gender' => $validated['gender'] ?? null,
                    'training_level' => $validated['training_level'] ?? null,
                    'gym_name' => $validated['gym_name'] ?? null,
                    'physical_limitations' => $validated['physical_limitations'] ?? null,
                    'injuries' => $validated['injuries'] ?? null,
                    'photo_url' => $photoPath,
                ]);
            }

            $lockedInvitation->update([
                'used_at' => now(),
                'accepted_user_id' => $user->id,
            ]);

            return $user;
        });

        $authToken = $user->createToken('api')->plainTextToken;

        return UserResource::make($user->load(['trainer', 'student']))
            ->response()
            ->setStatusCode(201)
            ->withCookie(ApiTokenCookieFactory::make($authToken));
    }

    /**
     * @return array<string, mixed>
     */
    private function trainerRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'photo' => ['nullable', 'image', 'max:8192'],
            'cref' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function studentRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'photo' => ['nullable', 'image', 'max:8192'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:40'],
            'training_level' => ['nullable', new Enum(TrainingLevel::class)],
            'gym_name' => ['nullable', 'string', 'max:255'],
            'physical_limitations' => ['nullable', 'string'],
            'injuries' => ['nullable', 'string'],
        ];
    }

    private function findInvitation(string $token): RegistrationInvitation
    {
        $hash = hash('sha256', $token);

        return RegistrationInvitation::query()
            ->where('token_hash', $hash)
            ->firstOrFail();
    }

    public static function issue(array $attributes): array
    {
        $token = Str::random(48);

        $invitation = RegistrationInvitation::create([
            ...$attributes,
            'token_hash' => hash('sha256', $token),
        ]);

        return [$invitation, $token];
    }
}
