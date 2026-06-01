<?php

namespace Tests\Feature\Feature\Student;

use App\Enums\TrainingSheetStatus;
use App\Enums\WorkoutSessionStatus;
use App\Models\Exercise;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\TrainingSheet;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class WorkoutSessionTest extends TestCase
{
    use RefreshDatabase;

    private User $studentUser;

    private Student $student;

    private Trainer $trainer;

    protected function setUp(): void
    {
        parent::setUp();

        $trainerUser = User::factory()->trainer()->create();
        $this->trainer = Trainer::factory()->create(['user_id' => $trainerUser->id]);

        $this->studentUser = User::factory()->student()->create();
        $this->student = Student::factory()->create([
            'user_id' => $this->studentUser->id,
            'trainer_id' => $this->trainer->id,
        ]);
    }

    #[Test]
    public function student_can_start_a_workout_session(): void
    {
        $sheet = TrainingSheet::factory()->create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
            'status' => TrainingSheetStatus::Active->value,
        ]);
        $day = $sheet->trainingDays()->create(['name' => 'Treino A', 'order' => 1]);

        $exercise = Exercise::factory()->create();
        $day->trainingExercises()->create([
            'exercise_id' => $exercise->id,
            'order' => 1,
            'series_mode' => 'simple',
            'prescription_type' => 'reps',
            'sets' => 3,
        ]);

        $response = $this->actingAs($this->studentUser)->postJson('/api/student/workout-sessions', [
            'training_day_id' => $day->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'started');

        $this->assertDatabaseHas('workout_sessions', [
            'student_id' => $this->student->id,
            'training_day_id' => $day->id,
        ]);
    }

    #[Test]
    public function student_cannot_start_workout_without_active_sheet(): void
    {
        $sheet = TrainingSheet::factory()->draft()->create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
        ]);
        $day = $sheet->trainingDays()->create(['name' => 'Treino A', 'order' => 1]);

        $response = $this->actingAs($this->studentUser)->postJson('/api/student/workout-sessions', [
            'training_day_id' => $day->id,
        ]);

        $response->assertUnprocessable();
    }

    #[Test]
    public function student_can_record_exercise_execution(): void
    {
        $sheet = TrainingSheet::factory()->active()->create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
        ]);
        $day = $sheet->trainingDays()->create(['name' => 'Treino A', 'order' => 1]);
        $exercise = Exercise::factory()->create();
        $trainingExercise = $day->trainingExercises()->create([
            'exercise_id' => $exercise->id,
            'order' => 1,
            'series_mode' => 'simple',
            'prescription_type' => 'reps',
        ]);

        $session = WorkoutSession::create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
            'training_sheet_id' => $sheet->id,
            'training_day_id' => $day->id,
            'started_at' => now(),
            'status' => WorkoutSessionStatus::Started->value,
        ]);

        $sessionExercise = $session->exercises()->create([
            'training_exercise_id' => $trainingExercise->id,
            'exercise_id' => $exercise->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->studentUser)->patchJson("/api/student/workout-session-exercises/{$sessionExercise->id}", [
            'status' => 'completed',
            'performed_sets' => 3,
            'performed_reps' => 10,
            'performed_weight' => 80.5,
            'difficulty' => 7,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.performed_weight', 80.5);
    }

    #[Test]
    public function student_can_finish_a_workout_session(): void
    {
        $sheet = TrainingSheet::factory()->active()->create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
        ]);
        $day = $sheet->trainingDays()->create(['name' => 'Treino A', 'order' => 1]);

        $session = WorkoutSession::create([
            'student_id' => $this->student->id,
            'trainer_id' => $this->trainer->id,
            'training_sheet_id' => $sheet->id,
            'training_day_id' => $day->id,
            'started_at' => now(),
            'status' => WorkoutSessionStatus::Started->value,
        ]);

        $response = $this->actingAs($this->studentUser)->patchJson("/api/student/workout-sessions/{$session->id}/finish", [
            'student_notes' => 'Treino muito bom!',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('workout_sessions', [
            'id' => $session->id,
            'status' => WorkoutSessionStatus::Completed->value,
        ]);
    }
}
