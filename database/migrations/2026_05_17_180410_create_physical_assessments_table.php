<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained('trainers')->cascadeOnDelete();
            $table->string('type')->default('physical_assessment');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('assessment_date');
            $table->string('input_mode'); // manual | automatic | approximation
            $table->string('manual_method_name')->nullable();
            $table->string('formula_used')->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('bmr_kcal', 7, 2)->nullable();
            $table->decimal('bmi', 5, 2)->nullable();
            $table->decimal('body_fat_percentage', 5, 2)->nullable();
            $table->decimal('lean_mass_percentage', 5, 2)->nullable();
            $table->decimal('fat_mass_kg', 5, 2)->nullable();
            $table->decimal('lean_mass_kg', 5, 2)->nullable();
            $table->decimal('waist_hip_ratio', 5, 3)->nullable();
            $table->json('calculation_metadata')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_assessments');
    }
};
