<?php

namespace Tests\Feature\Feature\Auth;

use App\Models\RegistrationInvitation;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegistrationInvitationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function super_admin_can_create_and_use_a_trainer_invitation_once(): void
    {
        config(['app.frontend_url' => 'http://localhost:5173']);

        $admin = User::factory()->superAdmin()->create();

        $inviteResponse = $this->actingAs($admin)->postJson('/api/super-admin/trainer-invitations', [
            'invited_name' => 'Maria Trainer',
            'email' => 'maria@test.com',
        ]);

        $inviteResponse->assertCreated()
            ->assertJsonPath('data.type', 'trainer');

        $inviteUrl = $inviteResponse->json('data.invite_url');
        $this->assertIsString($inviteUrl);
        $this->assertStringStartsWith('http://localhost:5173/convite/', $inviteUrl);

        $token = basename($inviteUrl);

        $this->getJson("/api/invitations/{$token}")
            ->assertOk()
            ->assertJsonPath('data.invited_name', 'Maria Trainer')
            ->assertJsonPath('data.email', null);

        $acceptResponse = $this->postJson("/api/invitations/{$token}/accept", [
            'name' => 'Maria Trainer',
            'email' => 'maria@test.com',
            'password' => 'password123',
            'cref' => '123-G/SP',
        ]);

        $acceptResponse->assertCreated()
            ->assertJsonPath('data.role', 'trainer');
        $acceptResponse->assertCookie(config('auth_api.cookie_name'));

        $this->assertDatabaseHas('trainers', [
            'name' => 'Maria Trainer',
            'cref' => '123-G/SP',
        ]);

        $this->assertNotNull(RegistrationInvitation::first()?->used_at);

        $this->postJson("/api/invitations/{$token}/accept", [
            'name' => 'Outra Pessoa',
            'email' => 'outra@test.com',
            'password' => 'password123',
        ])->assertGone();
    }

    #[Test]
    public function trainer_can_create_student_invitation(): void
    {
        config(['app.frontend_url' => 'http://localhost:5173']);
        Storage::fake('public');

        $trainer = Trainer::factory()->create();

        $response = $this->actingAs($trainer->user)->postJson('/api/trainer/student-invitations', [
            'invited_name' => 'Aluno Teste',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.type', 'student');

        $token = basename((string) $response->json('data.invite_url'));

        $acceptResponse = $this->call(
            'POST',
            "/api/invitations/{$token}/accept",
            [
                'name' => 'Aluno Teste',
                'email' => 'aluno@test.com',
                'password' => 'password123',
                'training_level' => 'beginner',
            ],
            [],
            ['photo' => UploadedFile::fake()->image('avatar.jpg')],
            ['HTTP_ACCEPT' => 'application/json']
        );

        $acceptResponse->assertCreated()
            ->assertJsonPath('data.role', 'student');
        $acceptResponse->assertCookie(config('auth_api.cookie_name'));

        $this->assertDatabaseHas('students', [
            'trainer_id' => $trainer->id,
            'name' => 'Aluno Teste',
            'anamnesis_completed_at' => null,
        ]);

        $student = Student::query()
            ->where('trainer_id', $trainer->id)
            ->where('name', 'Aluno Teste')
            ->firstOrFail();
        $this->assertNotNull($student->photo_url);
        Storage::disk('public')->assertExists($student->photo_url);
    }

    #[Test]
    public function invitee_chooses_the_login_email_even_if_the_invitation_has_a_legacy_email(): void
    {
        config(['app.frontend_url' => 'http://localhost:5173']);

        $trainer = Trainer::factory()->create();

        $token = 'legacy-invite-token';

        RegistrationInvitation::create([
            'type' => 'student',
            'token_hash' => hash('sha256', $token),
            'invited_by_user_id' => $trainer->user_id,
            'trainer_id' => $trainer->id,
            'invited_name' => 'Aluno Livre',
            'email' => 'email.legado@test.com',
        ]);

        $this->postJson("/api/invitations/{$token}/accept", [
            'name' => 'Aluno Livre',
            'email' => 'email.escolhido@test.com',
            'password' => 'password123',
        ])->assertCreated()
            ->assertJsonPath('data.email', 'email.escolhido@test.com');

        $this->assertDatabaseHas('users', [
            'email' => 'email.escolhido@test.com',
        ]);
    }
}
