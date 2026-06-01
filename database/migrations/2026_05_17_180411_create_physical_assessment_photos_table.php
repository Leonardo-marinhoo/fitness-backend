<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_assessment_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('physical_assessment_id')->constrained('physical_assessments')->cascadeOnDelete();
            $table->string('type'); // front | left_side | right_side | back
            $table->string('image_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_assessment_photos');
    }
};
