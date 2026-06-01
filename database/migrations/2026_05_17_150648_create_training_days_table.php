<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_days', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('training_sheet_id')->constrained('training_sheets')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('muscle_group_id')->nullable()->constrained('muscle_groups')->nullOnDelete();
            $table->string('day_of_week')->nullable();
            $table->integer('order')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_days');
    }
};
