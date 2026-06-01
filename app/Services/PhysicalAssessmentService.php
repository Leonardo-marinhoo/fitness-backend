<?php

namespace App\Services;

use App\Models\Student;

class PhysicalAssessmentService
{
    /**
     * Calculate BMI (Body Mass Index).
     * Formula: weight_kg / (height_m)²
     */
    public function calculateBmi(float $weightKg, float $heightCm): ?float
    {
        if ($heightCm <= 0) {
            return null;
        }

        $heightM = $heightCm / 100;

        return round($weightKg / ($heightM * $heightM), 2);
    }

    /**
     * Calculate BMR using Mifflin-St Jeor formula.
     * Male:   TMB = (10 × weight) + (6.25 × height) - (5 × age) + 5
     * Female: TMB = (10 × weight) + (6.25 × height) - (5 × age) - 161
     */
    public function calculateBmrMifflinStJeor(float $weightKg, float $heightCm, int $age, string $gender): ?float
    {
        if ($age <= 0) {
            return null;
        }

        $base = (10 * $weightKg) + (6.25 * $heightCm) - (5 * $age);

        $bmr = in_array(strtolower($gender), ['m', 'male', 'masculino'])
            ? $base + 5
            : $base - 161;

        return round($bmr, 2);
    }

    /**
     * Calculate BMR using Katch-McArdle formula (requires lean mass).
     * TMB = 370 + (21.6 × lean_mass_kg)
     */
    public function calculateBmrKatchMcArdle(float $leanMassKg): ?float
    {
        if ($leanMassKg <= 0) {
            return null;
        }

        return round(370 + (21.6 * $leanMassKg), 2);
    }

    /**
     * Calculate waist-hip ratio.
     * WHR = waist_cm / hip_cm
     */
    public function calculateWaistHipRatio(float $waistCm, float $hipCm): ?float
    {
        if ($hipCm <= 0) {
            return null;
        }

        return round($waistCm / $hipCm, 3);
    }

    /**
     * Calculate body composition from weight + body fat percentage.
     *
     * @return array{fat_mass_kg: float, lean_mass_kg: float, lean_mass_percentage: float}
     */
    public function calculateBodyComposition(float $weightKg, float $bodyFatPercentage): array
    {
        $fatMassKg = round($weightKg * ($bodyFatPercentage / 100), 2);
        $leanMassKg = round($weightKg - $fatMassKg, 2);
        $leanMassPercentage = round(100 - $bodyFatPercentage, 2);

        return [
            'fat_mass_kg' => $fatMassKg,
            'lean_mass_kg' => $leanMassKg,
            'lean_mass_percentage' => $leanMassPercentage,
        ];
    }

    /**
     * Calculate body fat percentage using Jackson & Pollock 7-site protocol.
     * Requires all 7 skinfolds in mm, age and gender.
     *
     * @param  array<string, float>  $skinfolds
     */
    public function calculateBodyFatJacksonPollock7(array $skinfolds, int $age, string $gender): ?float
    {
        $required = ['chest_mm', 'midaxillary_mm', 'triceps_mm', 'subscapular_mm', 'abdominal_mm', 'suprailiac_mm', 'thigh_mm'];

        foreach ($required as $site) {
            if (empty($skinfolds[$site])) {
                return null;
            }
        }

        $sum = array_sum(array_map(fn (string $k): float => (float) $skinfolds[$k], $required));

        $isMale = in_array(strtolower($gender), ['m', 'male', 'masculino']);

        if ($isMale) {
            $density = 1.112 - (0.00043499 * $sum) + (0.00000055 * ($sum ** 2)) - (0.00028826 * $age);
        } else {
            $density = 1.097 - (0.00046971 * $sum) + (0.00000056 * ($sum ** 2)) - (0.00012828 * $age);
        }

        $bodyFat = ((4.95 / $density) - 4.50) * 100;

        return round($bodyFat, 2);
    }

    /**
     * Build structured calculation metadata for transparency (the "formula icon").
     *
     * @param  array<string, mixed>  $calculations
     */
    public function buildCalculationMetadata(array $calculations): array
    {
        return $calculations;
    }

    /**
     * Orchestrate all calculations based on available data.
     * Returns array with computed fields and calculation_metadata.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function resolveCalculations(array $data, Student $student): array
    {
        $computed = [];
        $metadata = [];

        $weightKg = isset($data['weight_kg']) ? (float) $data['weight_kg'] : null;
        $heightCm = isset($data['height_cm']) ? (float) $data['height_cm'] : null;

        $gender = $data['gender'] ?? $student->gender;
        $birthDate = $student->birth_date;
        $age = $birthDate ? (int) $birthDate->age : null;

        // ── BMI ──────────────────────────────────────────────────────────────
        if ($weightKg && $heightCm) {
            $bmi = $this->calculateBmi($weightKg, $heightCm);
            $computed['bmi'] = $bmi;
            $metadata['bmi'] = [
                'formula' => 'weight_kg / (height_m)²',
                'inputs' => ['weight_kg' => $weightKg, 'height_cm' => $heightCm],
                'result' => $bmi,
            ];
        }

        // ── BMR Mifflin-St Jeor ───────────────────────────────────────────────
        if ($weightKg && $heightCm && $age && $gender) {
            $bmr = $this->calculateBmrMifflinStJeor($weightKg, $heightCm, $age, $gender);
            $computed['bmr_kcal'] = $bmr;
            $computed['formula_used'] = 'mifflin_st_jeor';
            $metadata['bmr'] = [
                'formula' => 'mifflin_st_jeor',
                'inputs' => ['weight_kg' => $weightKg, 'height_cm' => $heightCm, 'age' => $age, 'gender' => $gender],
                'result' => $bmr,
            ];
        }

        // ── Body fat via Jackson-Pollock 7 skinfolds ──────────────────────────
        $skinfolds = $data['skinfolds'] ?? [];
        if (! empty($skinfolds) && $age && $gender) {
            $bodyFat = $this->calculateBodyFatJacksonPollock7($skinfolds, $age, $gender);

            if ($bodyFat !== null) {
                $computed['body_fat_percentage'] = $bodyFat;
                $computed['formula_used'] = 'jackson_pollock_7';
                $metadata['body_fat'] = [
                    'formula' => 'jackson_pollock_7',
                    'inputs' => array_merge($skinfolds, ['age' => $age, 'gender' => $gender]),
                    'result' => $bodyFat,
                ];
            }
        }

        // ── Body composition from fat% ────────────────────────────────────────
        $bodyFatPct = $computed['body_fat_percentage'] ?? ($data['body_fat_percentage'] ?? null);

        if ($weightKg && $bodyFatPct !== null) {
            $composition = $this->calculateBodyComposition($weightKg, (float) $bodyFatPct);
            $computed = array_merge($computed, $composition);
            $metadata['body_composition'] = [
                'formula' => 'weight × fat% / (100 - fat%)',
                'inputs' => ['weight_kg' => $weightKg, 'body_fat_percentage' => $bodyFatPct],
                'result' => $composition,
            ];
        }

        // ── BMR Katch-McArdle (when lean mass available) ──────────────────────
        $leanMassKg = $computed['lean_mass_kg'] ?? ($data['lean_mass_kg'] ?? null);

        if ($leanMassKg !== null) {
            $bmrKatch = $this->calculateBmrKatchMcArdle((float) $leanMassKg);
            // Prefer Katch-McArdle when lean mass is known
            $computed['bmr_kcal'] = $bmrKatch;
            $computed['formula_used'] = 'katch_mcardle';
            $metadata['bmr'] = [
                'formula' => 'katch_mcardle',
                'inputs' => ['lean_mass_kg' => $leanMassKg],
                'result' => $bmrKatch,
            ];
        }

        // ── Waist-hip ratio ──────────────────────────────────────────────────
        $circumferences = $data['circumferences'] ?? [];
        $waistCm = $circumferences['waist_cm'] ?? null;
        $hipCm = $circumferences['hip_cm'] ?? null;

        if ($waistCm && $hipCm) {
            $whr = $this->calculateWaistHipRatio((float) $waistCm, (float) $hipCm);
            $computed['waist_hip_ratio'] = $whr;
            $metadata['waist_hip_ratio'] = [
                'formula' => 'waist_cm / hip_cm',
                'inputs' => ['waist_cm' => $waistCm, 'hip_cm' => $hipCm],
                'result' => $whr,
            ];
        }

        if (! empty($metadata)) {
            $computed['calculation_metadata'] = $metadata;
        }

        return $computed;
    }
}
