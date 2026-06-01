<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_session_exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workout_session_id')->constrained('workout_sessions')->cascadeOnDelete();
            $table->foreignId('training_exercise_id')->constrained('training_exercises')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            $table->string('status')->default('pending');
            $table->integer('performed_sets')->nullable();
            $table->integer('performed_reps')->nullable();
            $table->decimal('performed_weight', 8, 2)->nullable();
            $table->tinyInteger('difficulty')->nullable();
            $table->tinyInteger('pain_level')->nullable();
            $table->text('student_feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_session_exercises');
    }
};
