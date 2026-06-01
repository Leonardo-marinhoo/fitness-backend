<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_session_exercise_sets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workout_session_exercise_id')->constrained('workout_session_exercises')->cascadeOnDelete();
            $table->foreignId('training_exercise_set_id')->nullable()->constrained('training_exercise_sets')->nullOnDelete();
            $table->integer('set_number');
            $table->integer('performed_reps')->nullable();
            $table->decimal('performed_weight', 8, 2)->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->integer('distance_meters')->nullable();
            $table->tinyInteger('difficulty')->nullable();
            $table->tinyInteger('pain_level')->nullable();
            $table->boolean('completed')->default(false);
            $table->text('student_feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_session_exercise_sets');
    }
};
