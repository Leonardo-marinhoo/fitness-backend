<?php

use App\Support\Storage\PublicStoragePath;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->backfillTable('exercises', 'image_url');
        $this->backfillTable('student_anamnesis_photos', 'image_url');
        $this->backfillTable('physical_assessment_photos', 'image_url');
    }

    private function backfillTable(string $table, string $column): void
    {
        DB::table($table)
            ->whereNotNull($column)
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $column): void {
                foreach ($rows as $row) {
                    $normalized = PublicStoragePath::normalizeForDatabase($row->{$column});

                    if ($normalized === null || $normalized === $row->{$column}) {
                        continue;
                    }

                    DB::table($table)->where('id', $row->id)->update([$column => $normalized]);
                }
            });
    }

    public function down(): void
    {
        // Irreversível sem backup das URLs absolutas originais.
    }
};
