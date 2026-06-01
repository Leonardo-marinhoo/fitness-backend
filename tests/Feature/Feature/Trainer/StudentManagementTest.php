<?php

namespace Tests\Feature\Feature\Trainer;

use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $trainerUser;

    private Trainer $trainer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trainerUser = User::factory()->trainer()->create();
        $this->trainer = Trainer::factory()->create(['user_id' => $this->trainerUser->id]);
    }

    #[Test]
    public function trainer_can_list_their_students(): void
    {
        Student::factory()->count(3)->create(['trainer_id' => $this->trainer->id]);

        $response = $this->actingAs($this->trainerUser)->getJson('/api/trainer/students');

        $response->assertOk()
            ->assertJsonCount(3, 'data');
    }

    #[Test]
    public function trainer_can_create_a_student(): void
    {
        $response = $this->actingAs($this->trainerUser)->postJson('/api/trainer/students', [
            'name' => 'Novo Aluno',
            'email' => 'novoaluno@test.com',
            'password' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Novo Aluno');

        $this->assertDatabaseHas('users', ['email' => 'novoaluno@test.com', 'role' => 'student']);
        $this->assertDatabaseHas('students', ['trainer_id' => $this->trainer->id, 'name' => 'Novo Aluno']);
    }

    #[Test]
    public function trainer_can_view_their_student(): void
    {
        $student = Student::factory()->create(['trainer_id' => $this->trainer->id]);

        $response = $this->actingAs($this->trainerUser)->getJson("/api/trainer/students/{$student->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $student->id);
    }

    #[Test]
    public function trainer_cannot_view_another_trainers_student(): void
    {
        $otherTrainer = Trainer::factory()->create();
        $student = Student::factory()->create(['trainer_id' => $otherTrainer->id]);

        $response = $this->actingAs($this->trainerUser)->getJson("/api/trainer/students/{$student->id}");

        $response->assertForbidden();
    }

    #[Test]
    public function student_cannot_access_trainer_routes(): void
    {
        $studentUser = User::factory()->student()->create();

        $response = $this->actingAs($studentUser)->getJson('/api/trainer/students');

        $response->assertForbidden();
    }
}
