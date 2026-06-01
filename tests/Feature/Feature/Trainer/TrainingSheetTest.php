<?php

namespace Tests\Feature\Feature\Trainer;

use App\Enums\TrainingSheetStatus;
use App\Models\Exercise;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\TrainingSheet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TrainingSheetTest extends TestCase
{
    use RefreshDatabase;

    private User $trainerUser;

    private Trainer $trainer;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trainerUser = User::factory()->trainer()->create();
        $this->trainer = Trainer::factory()->create(['user_id' => $this->trainerUser->id]);

        $studentUser = User::factory()->student()->create();
        $this->student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'trainer_id' => $this->trainer->id,
        ]);
    }

    #[Test]
    public function trainer_can_create_a_training_sheet(): void
    {
        $response = $this->actingAs($this->trainerUser)->postJson('/api/trainer/training-sheets', [
            'student_id' => $this->student->id,
            'name' => 'Ficha de Hipertrofia',
            'start_date' => now()->toDateString(),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Ficha de Hipertrofia')
            ->assertJsonPath('data.status', 'draft');
    }

    #[Test]
    public function trainer_can_add_a_day_to_training_sheet(): void
    {
        $sheet = TrainingSheet::factory()->create([
            'trainer_id' => $this->trainer->id,
            'student_id' => $this->student->id,
        ]);

        $response = $this->actingAs($this->trainerUser)->postJson("/api/trainer/training-sheets/{$sheet->id}/days", [
            'name' => 'Treino A - Peito e Ombros',
            'order' => 1,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Treino A - Peito e Ombros');
    }

    #[Test]
    public function trainer_can_add_exercise_to_training_day(): void
    {
        $sheet = TrainingSheet::factory()->create([
            'trainer_id' => $this->trainer->id,
            'student_id' => $this->student->id,
        ]);
        $day = $sheet->trainingDays()->create(['name' => 'Treino A', 'order' => 1]);
        $exercise = Exercise::factory()->create();

        $response = $this->actingAs($this->trainerUser)->postJson("/api/trainer/training-days/{$day->id}/exercises", [
            'exercise_id' => $exercise->id,
            'series_mode' => 'simple',
            'prescription_type' => 'reps',
            'sets' => 3,
            'reps_min' => 8,
            'reps_max' => 12,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.sets', 3);

        $show = $this->actingAs($this->trainerUser)->getJson("/api/trainer/training-sheets/{$sheet->id}");

        $show->assertOk()
            ->assertJsonPath('data.training_days.0.training_exercises.0.sets', 3)
            ->assertJsonPath('data.training_days.0.training_exercises.0.exercise.id', $exercise->id);
    }

    #[Test]
    public function activating_a_sheet_replaces_previous_active_sheet(): void
    {
        $previousActive = TrainingSheet::factory()->active()->create([
            'trainer_id' => $this->trainer->id,
            'student_id' => $this->student->id,
        ]);

        $newSheet = TrainingSheet::factory()->draft()->create([
            'trainer_id' => $this->trainer->id,
            'student_id' => $this->student->id,
        ]);

        $this->actingAs($this->trainerUser)->postJson("/api/trainer/training-sheets/{$newSheet->id}/activate");

        $this->assertDatabaseHas('training_sheets', [
            'id' => $previousActive->id,
            'status' => TrainingSheetStatus::Replaced->value,
        ]);

        $this->assertDatabaseHas('training_sheets', [
            'id' => $newSheet->id,
            'status' => TrainingSheetStatus::Active->value,
        ]);
    }
}
