<?php

namespace App\Http\Controllers\Api\Student;

use App\Enums\AssessmentInputMode;
use App\Enums\AssessmentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Student\UpdateAnamnesisRequest;
use App\Http\Resources\StudentResource;
use App\Models\PhysicalAssessment;
use App\Services\PhysicalAssessmentService;
use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnamnesisController extends Controller
{
    public function __construct(private readonly PhysicalAssessmentService $assessmentService) {}

    public function show(Request $request): StudentResource
    {
        $student = $request->user()->student;

        return StudentResource::make($student->load(['user', 'anamnesisPhotos']));
    }

    public function update(UpdateAnamnesisRequest $request): StudentResource
    {
        $student = $request->user()->student;

        $data = $request->validated();

        $wasIncomplete = ! $student->hasCompletedAnamnesis();

        if ($wasIncomplete) {
            $data['anamnesis_completed_at'] = now();
        }

        $student->update($data);
        $student->refresh();

        if ($wasIncomplete && $student->weight && $student->height) {
            $this->createInitialAssessment($student);
        }

        return StudentResource::make($student->load('user'));
    }

    public function photos(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        $photos = $student->anamnesisPhotos()->get();

        return response()->json([
            'data' => $photos->map(fn ($photo) => [
                'id' => $photo->id,
                'type' => $photo->type->value,
                'image_url' => PublicStoragePath::urlForApi($photo->image_url),
                'created_at' => $photo->created_at->toIso8601String(),
            ]),
        ]);
    }

    public function uploadPhoto(Request $request): JsonResponse
    {
        $request->validate([
            'type' => ['required', 'string'],
            'photo' => ['required', 'image', 'max:10240'],
        ]);

        $student = $request->user()->student;

        $path = Storage::disk('public')->put('anamnesis-photos', $request->file('photo'));

        $photo = $student->anamnesisPhotos()->create([
            'type' => $request->type,
            'image_url' => $path,
        ]);

        return response()->json([
            'data' => [
                'id' => $photo->id,
                'type' => $photo->type->value,
                'image_url' => PublicStoragePath::urlForApi($photo->image_url),
            ],
        ], 201);
    }

    private function createInitialAssessment(\App\Models\Student $student): void
    {
        $data = [
            'weight_kg' => (float) $student->weight,
            'height_cm' => (float) $student->height,
        ];

        $calculated = $this->assessmentService->resolveCalculations($data, $student);

        PhysicalAssessment::create([
            'student_id' => $student->id,
            'trainer_id' => $student->trainer_id,
            'type' => AssessmentType::PhysicalAssessment,
            'title' => 'Avaliação física inicial - Anamnese',
            'description' => 'Avaliação gerada automaticamente a partir dos dados da anamnese do aluno.',
            'assessment_date' => now()->toDateString(),
            'input_mode' => AssessmentInputMode::Approximation,
            'weight_kg' => $data['weight_kg'],
            'height_cm' => $data['height_cm'],
            'bmi' => $calculated['bmi'] ?? null,
            'bmr_kcal' => $calculated['bmr_kcal'] ?? null,
            'formula_used' => $calculated['formula_used'] ?? null,
            'calculation_metadata' => $calculated['calculation_metadata'] ?? null,
        ]);
    }
}
