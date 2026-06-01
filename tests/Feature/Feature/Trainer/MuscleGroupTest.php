<?php

namespace Tests\Feature\Feature\Trainer;

use App\Models\MuscleGroup;
use App\Models\Trainer;
use App\Models\User;
use Database\Seeders\MuscleGroupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MuscleGroupTest extends TestCase
{
    use RefreshDatabase;

    private User $trainerUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trainerUser = User::factory()->trainer()->create();
        Trainer::factory()->create(['user_id' => $this->trainerUser->id]);
    }

    #[Test]
    public function migration_seeds_default_muscle_groups(): void
    {
        $this->assertSame(count(MuscleGroupSeeder::NAMES), MuscleGroup::count());
    }

    #[Test]
    public function trainer_can_list_muscle_groups(): void
    {
        $response = $this->actingAs($this->trainerUser)->getJson('/api/trainer/muscle-groups');

        $response->assertOk()
            ->assertJsonCount(count(MuscleGroupSeeder::NAMES), 'data')
            ->assertJsonPath('data.0.name', 'Abdômen');
    }

    #[Test]
    public function seed_migration_is_idempotent(): void
    {
        (new MuscleGroupSeeder)->run();

        $this->assertSame(count(MuscleGroupSeeder::NAMES), MuscleGroup::count());
    }
}
