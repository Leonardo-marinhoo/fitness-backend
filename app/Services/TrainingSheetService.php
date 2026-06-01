<?php

namespace App\Services;

use App\Enums\TrainingSheetStatus;
use App\Models\TrainingSheet;
use Illuminate\Support\Facades\DB;

class TrainingSheetService
{
    public function activate(TrainingSheet $sheet): TrainingSheet
    {
        DB::transaction(function () use ($sheet): void {
            TrainingSheet::query()
                ->where('student_id', $sheet->student_id)
                ->where('status', TrainingSheetStatus::Active->value)
                ->where('id', '!=', $sheet->id)
                ->update(['status' => TrainingSheetStatus::Replaced->value]);

            $sheet->update(['status' => TrainingSheetStatus::Active->value]);
        });

        return $sheet->fresh();
    }

    public function archive(TrainingSheet $sheet): TrainingSheet
    {
        $sheet->update(['status' => TrainingSheetStatus::Archived->value]);

        return $sheet->fresh();
    }

    public function duplicate(TrainingSheet $sheet, int $studentId): TrainingSheet
    {
        return DB::transaction(function () use ($sheet, $studentId): TrainingSheet {
            $newSheet = $sheet->replicate([]);
            $newSheet->student_id = $studentId;
            $newSheet->status = TrainingSheetStatus::Draft->value;
            $newSheet->save();

            foreach ($sheet->trainingDays()->with('trainingExercises.setDetails')->get() as $day) {
                $newDay = $day->replicate([]);
                $newDay->training_sheet_id = $newSheet->id;
                $newDay->save();

                foreach ($day->trainingExercises as $exercise) {
                    $newExercise = $exercise->replicate([]);
                    $newExercise->training_day_id = $newDay->id;
                    $newExercise->save();

                    foreach ($exercise->setDetails as $set) {
                        $newSet = $set->replicate([]);
                        $newSet->training_exercise_id = $newExercise->id;
                        $newSet->save();
                    }
                }
            }

            return $newSheet->load('trainingDays.trainingExercises');
        });
    }
}
