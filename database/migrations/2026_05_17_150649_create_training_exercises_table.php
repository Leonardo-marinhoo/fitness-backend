<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('training_day_id')->constrained('training_days')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->integer('order')->default(0);
            $table->string('series_mode')->default('simple');
            $table->string('prescription_type')->default('reps');
            $table->integer('sets')->nullable();
            $table->integer('reps_min')->nullable();
            $table->integer('reps_max')->nullable();
            $table->string('reps_text')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->integer('distance_meters')->nullable();
            $table->decimal('target_weight', 8, 2)->nullable();
            $table->integer('rest_seconds')->nullable();
            $table->string('cadence')->nullable();
            $table->integer('rir')->nullable();
            $table->integer('rpe')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_exercises');
    }
};
