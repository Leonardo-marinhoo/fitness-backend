<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Enums\AssessmentInputMode;
use App\Enums\AssessmentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\StorePhysicalAssessmentRequest;
use App\Http\Requests\Api\Trainer\UpdatePhysicalAssessmentRequest;
use App\Http\Resources\PhysicalAssessmentResource;
use App\Models\PhysicalAssessment;
use App\Models\Student;
use App\Services\PhysicalAssessmentService;
use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class PhysicalAssessmentController extends Controller
{
    public function __construct(private readonly PhysicalAssessmentService $assessmentService) {}

    public function index(Request $request, Student $student): AnonymousResourceCollection
    {
        $trainer = $request->user()->trainer;
        abort_if($student->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $assessments = $student->physicalAssessments()
            ->with(['circumference', 'skinfold', 'photos'])
            ->orderByDesc('assessment_date')
            ->get();

        return PhysicalAssessmentResource::collection($assessments);
    }

    public function store(StorePhysicalAssessmentRequest $request, Student $student): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($student->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $data = $request->validated();

        $isManual = ($data['input_mode'] ?? '') === AssessmentInputMode::Manual->value;

        if (! $isManual) {
            $calculated = $this->assessmentService->resolveCalculations($data, $student);
            $data = array_merge($data, $calculated);
        }

        if (empty($data['title'])) {
            $data['title'] = 'Avaliação física - '.now()->format('d/m/Y');
        }

        $data['type'] = AssessmentType::PhysicalAssessment->value;

        $assessment = $student->physicalAssessments()->create(array_merge(
            $data,
            ['trainer_id' => $trainer->id]
        ));

        if (! empty($data['circumferences'])) {
            $assessment->circumference()->create($data['circumferences']);
        }

        if (! empty($data['skinfolds'])) {
            $assessment->skinfold()->create($data['skinfolds']);
        }

        return PhysicalAssessmentResource::make($assessment->load(['circumference', 'skinfold', 'photos']))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, PhysicalAssessment $physicalAssessment): PhysicalAssessmentResource
    {
        $trainer = $request->user()->trainer;
        abort_if($physicalAssessment->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        return PhysicalAssessmentResource::make(
            $physicalAssessment->load(['circumference', 'skinfold', 'photos'])
        );
    }

    public function update(UpdatePhysicalAssessmentRequest $request, PhysicalAssessment $physicalAssessment): PhysicalAssessmentResource
    {
        $trainer = $request->user()->trainer;
        abort_if($physicalAssessment->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $data = $request->validated();

        $isManual = $physicalAssessment->input_mode === AssessmentInputMode::Manual;

        if (! $isManual) {
            $calculated = $this->assessmentService->resolveCalculations(
                array_merge($physicalAssessment->toArray(), $data),
                $physicalAssessment->student
            );
            $data = array_merge($data, $calculated);
        }

        $physicalAssessment->update($data);

        if (isset($data['circumferences'])) {
            $physicalAssessment->circumference()->updateOrCreate(
                ['physical_assessment_id' => $physicalAssessment->id],
                $data['circumferences']
            );
        }

        if (isset($data['skinfolds'])) {
            $physicalAssessment->skinfold()->updateOrCreate(
                ['physical_assessment_id' => $physicalAssessment->id],
                $data['skinfolds']
            );
        }

        return PhysicalAssessmentResource::make(
            $physicalAssessment->fresh()->load(['circumference', 'skinfold', 'photos'])
        );
    }

    public function destroy(Request $request, PhysicalAssessment $physicalAssessment): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($physicalAssessment->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $physicalAssessment->delete();

        return response()->json(['message' => 'Avaliação removida com sucesso.']);
    }

    public function uploadPhoto(Request $request, PhysicalAssessment $physicalAssessment): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($physicalAssessment->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $request->validate([
            'type' => ['required', 'string'],
            'photo' => ['required', 'image', 'max:10240'],
        ]);

        $path = Storage::disk('public')->put('assessment-photos', $request->file('photo'));

        $photo = $physicalAssessment->photos()->create([
            'type' => $request->type,
            'image_url' => $path,
        ]);

        return response()->json([
            'data' => [
                'id' => $photo->id,
                'type' => $photo->type->value,
                'image_url' => PublicStoragePath::urlForApi($path),
            ],
        ], 201);
    }
}
