<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainers', function (Blueprint $table): void {
            $table->string('photo_url')->nullable()->after('phone');
        });

        Schema::create('registration_invitations', function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            $table->string('token_hash')->unique();
            $table->foreignId('invited_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained('trainers')->cascadeOnDelete();
            $table->string('invited_name')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->foreignId('accepted_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'used_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_invitations');

        Schema::table('trainers', function (Blueprint $table): void {
            $table->dropColumn('photo_url');
        });
    }
};
