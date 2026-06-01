<?php

namespace Tests\Feature\Feature\Student;

use App\Models\PhysicalAssessment;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AnamnesisTest extends TestCase
{
    use RefreshDatabase;

    private User $studentUser;

    private Student $student;

    #[Test]
    public function student_can_complete_anamnesis_and_creates_initial_assessment(): void
    {
        $response = $this->actingAs($this->studentUser)->patchJson('/api/student/anamnesis', [
            'goal' => 'Hipertrofia',
            'training_level' => 'intermediate',
            'height' => 175,
            'weight' => 80,
            'gender' => 'male',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.has_completed_anamnesis', true);

        $this->student->refresh();
        $this->assertNotNull($this->student->anamnesis_completed_at);

        $this->assertDatabaseHas('physical_assessments', [
            'student_id' => $this->student->id,
            'title' => 'Avaliação física inicial - Anamnese',
        ]);
    }

    #[Test]
    public function student_can_upload_anamnesis_photo(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->studentUser)->post('/api/student/anamnesis/photos', [
            'type' => 'front',
            'photo' => UploadedFile::fake()->image('front.jpg'),
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.type', 'front');

        $this->assertDatabaseHas('student_anamnesis_photos', [
            'student_id' => $this->student->id,
            'type' => 'front',
        ]);
    }

    #[Test]
    public function student_user_without_profile_receives_not_found(): void
    {
        $orphanUser = User::factory()->student()->create();

        $response = $this->actingAs($orphanUser)->patchJson('/api/student/anamnesis', [
            'goal' => 'Força',
        ]);

        $response->assertNotFound()
            ->assertJson(['message' => 'Perfil de aluno não encontrado.']);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $trainerUser = User::factory()->trainer()->create();
        $trainer = Trainer::factory()->create(['user_id' => $trainerUser->id]);

        $this->studentUser = User::factory()->student()->create();
        $this->student = Student::factory()->create([
            'user_id' => $this->studentUser->id,
            'trainer_id' => $trainer->id,
        ]);
    }
}
