<?php

use Database\Seeders\MuscleGroupSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('muscle_groups')) {
            return;
        }

        (new MuscleGroupSeeder)->run();
    }

    public function down(): void
    {
        // Dados de referência — não removemos no rollback.
    }
};
