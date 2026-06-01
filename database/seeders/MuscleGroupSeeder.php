<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MuscleGroupSeeder extends Seeder
{
    /**
     * Grupos musculares padrão da biblioteca de exercícios.
     *
     * @var list<string>
     */
    public const NAMES = [
        'Peito',
        'Costas',
        'Ombros',
        'Bíceps',
        'Tríceps',
        'Quadríceps',
        'Posterior de coxa',
        'Glúteos',
        'Panturrilha',
        'Abdômen',
        'Cardio',
        'Mobilidade',
    ];

    public function run(): void
    {
        $now = now();

        foreach (self::NAMES as $name) {
            DB::table('muscle_groups')->insertOrIgnore([
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
