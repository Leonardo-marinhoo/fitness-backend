<?php

namespace Tests\Feature\Feature\Auth;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function trainer_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->trainer()->create([
            'email' => 'trainer@test.com',
            'password' => bcrypt('password'),
        ]);
        Trainer::factory()->create(['user_id' => $user->id]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'trainer@test.com',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.role', 'trainer');
    }

    #[Test]
    public function student_can_login_with_valid_credentials(): void
    {
        User::factory()->student()->create([
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'student@test.com',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.role', 'student');
    }

    #[Test]
    public function login_sets_a_long_lived_auth_cookie(): void
    {
        config(['auth_api.max_age_minutes' => 60 * 24 * 365 * 20]);

        User::factory()->student()->create([
            'email' => 'student@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'student@test.com',
            'password' => 'password',
        ]);

        $cookie = collect($response->headers->getCookies())
            ->first(fn ($cookie) => $cookie->getName() === config('auth_api.cookie_name'));

        $response->assertOk();
        $this->assertNotNull($cookie);
        $this->assertGreaterThan(now()->addYears(19)->timestamp, $cookie->getExpiresTime());
    }

    #[Test]
    public function login_fails_with_invalid_credentials(): void
    {
        User::factory()->trainer()->create(['email' => 'trainer@test.com']);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'trainer@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertUnprocessable();
    }

    #[Test]
    public function authenticated_user_can_access_me_route(): void
    {
        $user = User::factory()->trainer()->create();

        $response = $this->actingAs($user)->getJson('/api/auth/me');

        $response->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    #[Test]
    public function authenticated_user_can_logout(): void
    {
        $user = User::factory()->trainer()->create();

        $response = $this->actingAs($user)->postJson('/api/auth/logout');

        $response->assertOk()
            ->assertJsonPath('message', 'Sessão encerrada.');
    }
}
