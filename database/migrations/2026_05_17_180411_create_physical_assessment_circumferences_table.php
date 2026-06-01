<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_assessment_circumferences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('physical_assessment_id')->constrained('physical_assessments')->cascadeOnDelete();
            $table->decimal('waist_cm', 5, 2)->nullable();
            $table->decimal('abdomen_cm', 5, 2)->nullable();
            $table->decimal('hip_cm', 5, 2)->nullable();
            $table->decimal('right_arm_relaxed_cm', 5, 2)->nullable();
            $table->decimal('right_arm_flexed_cm', 5, 2)->nullable();
            $table->decimal('right_calf_cm', 5, 2)->nullable();
            $table->decimal('right_thigh_cm', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_assessment_circumferences');
    }
};
