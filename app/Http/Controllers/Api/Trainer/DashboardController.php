<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $trainer = $request->user()->trainer;

        $students = $trainer->students()->with('user')->get();

        $totalStudents = $students->count();

        $newStudentsThisMonth = $students->filter(
            fn ($s) => $s->created_at->isCurrentMonth()
        );

        $activeSheets = $trainer->trainingSheets()->where('status', 'active')->count();

        $sessions = $trainer->physicalAssessments()
            ->whereDate('created_at', today())
            ->count();

        $pendingAnamneses = $students->filter(
            fn ($s) => $s->hasCompletedAnamnesis() && $s->anamnesis_viewed_by_trainer_at === null
        );

        $sessionsToday = $trainer->students()
            ->join('workout_sessions', 'students.id', '=', 'workout_sessions.student_id')
            ->whereDate('workout_sessions.finished_at', today())
            ->where('workout_sessions.status', 'completed')
            ->count();

        $sessionsThisWeek = $trainer->students()
            ->join('workout_sessions', 'students.id', '=', 'workout_sessions.student_id')
            ->where('workout_sessions.started_at', '>=', now()->startOfWeek())
            ->count();

        return response()->json([
            'data' => [
                'total_students' => $totalStudents,
                'active_sheets' => $activeSheets,
                'sessions_today' => $sessionsToday,
                'sessions_this_week' => $sessionsThisWeek,
                'pending_anamneses' => StudentResource::collection($pendingAnamneses->values()),
                'new_students_this_month' => StudentResource::collection($newStudentsThisMonth->values()),
            ],
        ]);
    }
}
