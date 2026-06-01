<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('muscle_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        DB::table('muscle_groups')->insert([
            ['name' => 'Peito', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Costas', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ombros', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bíceps', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tríceps', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Quadríceps', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Posterior de coxa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Glúteos', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Panturrilha', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Abdômen', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cardio', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mobilidade', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('muscle_groups');
    }
};
