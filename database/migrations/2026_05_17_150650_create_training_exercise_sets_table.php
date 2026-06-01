<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_exercise_sets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('training_exercise_id')->constrained('training_exercises')->cascadeOnDelete();
            $table->integer('set_number');
            $table->string('set_type')->default('normal');
            $table->integer('target_reps')->nullable();
            $table->integer('target_reps_min')->nullable();
            $table->integer('target_reps_max')->nullable();
            $table->decimal('target_weight', 8, 2)->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->integer('distance_meters')->nullable();
            $table->integer('rest_seconds')->nullable();
            $table->integer('rir')->nullable();
            $table->integer('rpe')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_exercise_sets');
    }
};
