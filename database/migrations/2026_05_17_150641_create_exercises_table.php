<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('muscle_group_id')->nullable()->constrained('muscle_groups')->nullOnDelete();
            $table->string('category')->nullable();
            $table->string('equipment')->nullable();
            $table->string('video_url')->nullable();
            $table->string('image_url')->nullable();
            $table->text('instructions')->nullable();
            $table->boolean('is_global')->default(true);
            $table->foreignId('created_by_trainer_id')->nullable()->constrained('trainers')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
