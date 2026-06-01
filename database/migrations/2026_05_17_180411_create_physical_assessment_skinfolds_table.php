<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_assessment_skinfolds', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('physical_assessment_id')->constrained('physical_assessments')->cascadeOnDelete();
            $table->decimal('abdominal_mm', 5, 2)->nullable();
            $table->decimal('triceps_mm', 5, 2)->nullable();
            $table->decimal('suprailiac_mm', 5, 2)->nullable();
            $table->decimal('midaxillary_mm', 5, 2)->nullable();
            $table->decimal('subscapular_mm', 5, 2)->nullable();
            $table->decimal('chest_mm', 5, 2)->nullable();
            $table->decimal('thigh_mm', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_assessment_skinfolds');
    }
};
