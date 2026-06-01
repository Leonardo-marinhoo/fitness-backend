<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\PhysicalAssessmentResource;
use App\Models\PhysicalAssessment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PhysicalAssessmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $student = $request->user()->student;

        $assessments = $student->physicalAssessments()
            ->with(['circumference', 'skinfold', 'photos'])
            ->orderByDesc('assessment_date')
            ->get();

        return PhysicalAssessmentResource::collection($assessments);
    }

    public function show(Request $request, PhysicalAssessment $physicalAssessment): PhysicalAssessmentResource
    {
        $student = $request->user()->student;
        abort_if($physicalAssessment->student_id !== $student->id, 403, 'Acesso negado.');

        return PhysicalAssessmentResource::make(
            $physicalAssessment->load(['circumference', 'skinfold', 'photos'])
        );
    }
}
